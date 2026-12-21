<?php

namespace App\Http\Controllers\Pencari;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Facility;
use App\Models\Kost;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\RoommatePost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PencariDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Strict Syariah Filter: hanya tampilkan kost sesuai gender pencari
        $query = Kost::query()
            ->where('is_verified', true)
            ->with(['rooms', 'facilities', 'user', 'reviews']);

        if ($user && $user->gender) {
            $query->where('tipe_kost', $user->gender);
        }

        // Robot Matching Parameters (Slide 7 & 10)
        $maxBudget = $request->query('max_budget');
        $selectedFacilities = $request->query('facilities', []);

        if ($maxBudget) {
            $query->whereHas('rooms', function ($q) use ($maxBudget) {
                $q->where('harga_bulanan', '<=', $maxBudget)
                    ->where('status', 'tersedia');
            });
        }

        if (! empty($selectedFacilities)) {
            foreach ($selectedFacilities as $facilityId) {
                $query->whereHas('facilities', function ($q) use ($facilityId) {
                    $q->where('facilities.id', $facilityId);
                });
            }
        }

        $kosts = $query->latest()->get();
        $allFacilities = Facility::all();

        // Kamar yang sedang dihuni (Mode Penghuni)
        $currentRoom = $user->currentRoom()
            ? $user->currentRoom()->with(['kost.user', 'kost.facilities', 'kost.reviews.user'])->first()
            : null;

        // Tagihan Saya: Hanya tampilkan tagihan kamar pada kost yang sedang dihuni saat ini
        $myBillings = $currentRoom
            ? Billing::where('room_id', $currentRoom->id)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                        ->orWhereNull('user_id');
                })
                ->with('room.kost')
                ->latest()
                ->get()
            : collect();

        // Tiket keluhan: Hanya tampilkan tiket keluhan untuk kamar kost yang sedang dihuni saat ini
        $myTickets = $currentRoom
            ? MaintenanceTicket::where('room_id', $currentRoom->id)
                ->where('user_id', $user->id)
                ->with('room.kost')
                ->latest()
                ->get()
            : collect();

        // Roommate Finder (Slide 10 & 14) - Strictly filtered by Syariah gender
        $roommatesQuery = RoommatePost::with('user');
        if ($user && $user->gender) {
            $roommatesQuery->where('tipe_gender', $user->gender);
        }
        $roommates = $roommatesQuery->latest()->get();

        // Permohonan sewa kamar aktif yang sedang menunggu verifikasi
        $myApplication = RoomApplication::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->with(['room.kost.user'])
            ->latest()
            ->first();

        $appliedRoomIds = RoomApplication::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->pluck('room_id')
            ->toArray();

        return view('pencari.dashboard', compact(
            'kosts',
            'allFacilities',
            'myBillings',
            'myTickets',
            'roommates',
            'currentRoom',
            'user',
            'maxBudget',
            'selectedFacilities',
            'myApplication',
            'appliedRoomIds'
        ));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Jika user sedang menghuni kamar, otomatis gunakan kamar tersebut
        if ($user->isPenghuni()) {
            $validated = $request->validate([
                'judul' => 'required|string|max:150',
                'deskripsi' => 'required|string',
            ]);
            $validated['room_id'] = $user->current_room_id;
        } else {
            $validated = $request->validate([
                'room_id' => 'required|exists:rooms,id',
                'judul' => 'required|string|max:150',
                'deskripsi' => 'required|string',
            ]);
        }

        $validated['user_id'] = $user->id;
        $validated['status'] = 'menunggu';

        MaintenanceTicket::create($validated);

        return back()->with('status', 'Laporan komplain fasilitas berhasil dikirim ke pemilik kost.');
    }

    /**
     * Pengajuan Menempati / Sewa Kamar Kost (Membutuhkan Verifikasi Pemilik)
     */
    public function rentRoom(Room $room): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isPenghuni()) {
            return back()->with('error', 'Kamu saat ini sudah menempati kamar kost. Silakan keluar/check-out terlebih dahulu jika ingin pindah kost.');
        }

        if (! $room->kost->is_verified) {
            return back()->with('error', 'Kost ini belum diverifikasi oleh Admin Unimal.');
        }

        if ($room->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kamar ini baru saja terisi atau tidak tersedia.');
        }

        // Syariah Check: pastikan tipe kost sesuai gender pencari
        if ($user->gender && $room->kost->tipe_kost !== $user->gender) {
            return back()->with('error', 'Kamar ini tidak sesuai dengan kriteria Syariah gender kamu.');
        }

        // Cek apakah sudah pernah mengajukan untuk kamar ini
        $existing = RoomApplication::where('user_id', $user->id)
            ->where('room_id', $room->id)
            ->where('status', 'menunggu')
            ->first();

        if ($existing) {
            return back()->with('error', 'Permohonan untuk kamar ini sudah diajukan dan sedang menunggu verifikasi pemilik kost.');
        }

        // Batalkan permohonan lama lainnya yang masih menunggu agar tidak ganda
        RoomApplication::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        // Buat permohonan baru
        RoomApplication::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'status' => 'menunggu',
        ]);

        return redirect()->route('pencari.dashboard')->with('status', "Permohonan menempati {$room->nomor_kamar} di {$room->kost->nama_kost} berhasil dikirim! Mohon menunggu verifikasi dari pemilik kost.");
    }

    /**
     * Batalkan Permohonan Menempati Kamar
     */
    public function cancelApplication(RoomApplication $application): RedirectResponse
    {
        if ($application->user_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status === 'menunggu') {
            $application->update(['status' => 'dibatalkan']);
        }

        return back()->with('status', 'Permohonan sewa kamar berhasil dibatalkan.');
    }

    /**
     * Fitur Keluar dari Kost (Check-Out) untuk kembali mencari kost baru
     */
    public function checkout(): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->isPenghuni()) {
            return back()->with('error', 'Kamu saat ini belum menempati kamar kost.');
        }

        // Mencegah penghuni keluar jika masih ada tagihan kost yang belum lunas
        $unpaidCount = $user->unpaidBillingsCount();
        if ($unpaidCount > 0) {
            return back()->with('error', "Kamu tidak dapat check-out karena masih memiliki {$unpaidCount} tagihan kost yang belum lunas. Harap lunasi seluruh tagihan via QRIS/Pemilik terlebih dahulu.");
        }

        $room = $user->currentRoom;
        if ($room) {
            $room->update([
                'status' => 'tersedia',
                'user_id' => null,
            ]);
        }

        $user->update([
            'current_room_id' => null,
        ]);

        return redirect()->route('pencari.dashboard')->with('status', 'Kamu telah berhasil check-out / keluar dari kost. Dashboard kamu kini kembali ke Mode Pencari Kost. Selamat mencari kost baru!');
    }

    /**
     * Simulasi Pembayaran Otomatis QRIS / Midtrans (Slide 10 & 14)
     */
    public function payBilling(Billing $billing): RedirectResponse
    {
        $user = Auth::user();
        $isOwnBilling = $billing->user_id === $user->id;
        $isUnassignedRoomBilling = $billing->user_id === null && $billing->room_id === $user->current_room_id;

        if (! $isOwnBilling && ! $isUnassignedRoomBilling) {
            abort(403);
        }

        $billing->update([
            'status' => 'lunas',
            'user_id' => $user->id,
        ]);

        return back()->with('status', 'Pembayaran QRIS via Midtrans berhasil diverifikasi otomatis! Tagihan telah LUNAS. ☕');
    }

    /**
     * Posting Roommate Finder Baru (Slide 10 & 14)
     */
    public function storeRoommate(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'kampus_jurusan' => 'required|string|max:100',
            'budget_patungan' => 'required|numeric|min:0',
            'lokasi_diinginkan' => 'required|string|max:150',
            'kriteria' => 'required|string|max:500',
            'no_wa' => 'nullable|string|max:20',
        ]);

        $validated['user_id'] = $user->id;
        $validated['tipe_gender'] = $user->gender ?? 'putra';
        $validated['status'] = 'mencari';

        RoommatePost::create($validated);

        return back()->with('status', 'Postingan Roommate berhasil dipublikasikan! Semoga lekas dapat teman sekamar yang sefrekuensi. 🤝');
    }

    /**
     * Update Postingan Roommate Finder Milik Sendiri
     */
    public function updateRoommate(RoommatePost $roommatePost, Request $request): RedirectResponse
    {
        if ($roommatePost->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'kampus_jurusan' => 'required|string|max:100',
            'budget_patungan' => 'required|numeric|min:0',
            'lokasi_diinginkan' => 'required|string|max:150',
            'kriteria' => 'required|string|max:500',
            'no_wa' => 'nullable|string|max:20',
        ]);

        $roommatePost->update($validated);

        return back()->with('status', 'Iklan Roommate Finder kamu berhasil diperbarui! 🤝');
    }

    /**
     * Hapus Postingan Roommate Finder Milik Sendiri
     */
    public function destroyRoommate(RoommatePost $roommatePost): RedirectResponse
    {
        if ($roommatePost->user_id !== Auth::id()) {
            abort(403);
        }

        $roommatePost->delete();

        return back()->with('status', 'Iklan Roommate Finder kamu berhasil dihapus. Semoga sudah dapat teman sekamar yang sefrekuensi! 🤝');
    }
}

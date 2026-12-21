<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Facility;
use App\Models\Kost;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PemilikDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Ambil kost milik user
        $myKosts = Kost::where('user_id', $user->id)
            ->with(['rooms.billings', 'rooms.maintenanceTickets', 'facilities'])
            ->get();

        $kostIds = $myKosts->pluck('id');
        $rooms = Room::whereIn('kost_id', $kostIds)->with('kost')->get();
        $roomIds = $rooms->pluck('id');

        $billings = Billing::whereIn('room_id', $roomIds)->with(['room.kost', 'user'])->latest()->get();
        $tickets = MaintenanceTicket::whereIn('room_id', $roomIds)->with(['room.kost', 'user'])->latest()->get();

        // Permohonan sewa kamar yang menunggu verifikasi pemilik
        $pendingApplications = RoomApplication::whereIn('room_id', $roomIds)
            ->where('status', 'menunggu')
            ->with(['room.kost', 'user'])
            ->latest()
            ->get();

        $totalKamar = $rooms->count();
        $kamarKosong = $rooms->where('status', 'tersedia')->count();
        $kamarTerisi = $rooms->where('status', 'terisi')->count();
        $totalTagihanPending = $billings->where('status', 'belum_lunas')->sum('nominal');
        $allFacilities = Facility::all();

        return view('pemilik.dashboard', compact(
            'myKosts',
            'rooms',
            'billings',
            'tickets',
            'pendingApplications',
            'totalKamar',
            'kamarKosong',
            'kamarTerisi',
            'totalTagihanPending',
            'allFacilities'
        ));
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'nomor_kamar' => 'required|string|max:50',
            'harga_bulanan' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,terisi',
            'deskripsi' => 'nullable|string',
        ]);

        // Verifikasi pemilik kost
        $kost = Kost::where('id', $validated['kost_id'])->where('user_id', Auth::id())->firstOrFail();

        Room::create($validated);

        return back()->with('status', 'Kamar berhasil ditambahkan.');
    }

    public function updateRoomStatus(Room $room, Request $request): RedirectResponse
    {
        // Pastikan pemilik kamar sesuai
        if ($room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:tersedia,terisi',
        ]);

        if ($validated['status'] === 'tersedia' && $room->user_id !== null) {
            $previousUserId = $room->user_id;
            $room->update([
                'status' => 'tersedia',
                'user_id' => null,
            ]);

            User::where('id', $previousUserId)
                ->where('current_room_id', $room->id)
                ->update(['current_room_id' => null]);
        } else {
            $room->update($validated);
        }

        return back()->with('status', 'Status kamar berhasil diperbarui.');
    }

    public function storeBilling(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'jenis_tagihan' => 'required|in:sewa,listrik,air,lainnya',
            'nominal' => 'required|numeric|min:0',
            'jatuh_tempo' => 'required|date',
            'status' => 'nullable|in:lunas,belum_lunas',
            'keterangan' => 'nullable|string',
        ]);

        $room = Room::with('kost')->findOrFail($validated['room_id']);
        if ($room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        $validated['status'] = $validated['status'] ?? 'belum_lunas';
        $validated['user_id'] = $room->user_id;

        Billing::create($validated);

        return back()->with('status', 'Tagihan berhasil dicatat ke sistem.');
    }

    public function updateBillingStatus(Billing $billing, Request $request): RedirectResponse
    {
        if ($billing->room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        $newStatus = $request->input('status');
        if (! in_array($newStatus, ['lunas', 'belum_lunas'])) {
            $newStatus = $billing->status === 'lunas' ? 'belum_lunas' : 'lunas';
        }

        $billing->update([
            'status' => $newStatus,
        ]);

        $statusText = $newStatus === 'lunas' ? 'LUNAS ✅' : 'BELUM LUNAS ⏳';

        return back()->with('status', "Status pembayaran tagihan {$billing->jenis_tagihan} berhasil diubah menjadi {$statusText}.");
    }

    public function destroyBilling(Billing $billing): RedirectResponse
    {
        if ($billing->room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        if ($billing->status !== 'lunas') {
            return back()->with('error', 'Hanya tagihan yang sudah lunas yang dapat dihapus dari riwayat.');
        }

        $billing->delete();

        return back()->with('status', 'Riwayat tagihan yang telah lunas berhasil dihapus.');
    }

    public function clearPaidBillings(): RedirectResponse
    {
        $myKosts = Kost::where('user_id', Auth::id())->pluck('id');
        $roomIds = Room::whereIn('kost_id', $myKosts)->pluck('id');

        $deletedCount = Billing::whereIn('room_id', $roomIds)
            ->where('status', 'lunas')
            ->delete();

        return back()->with('status', "Berhasil menghapus {$deletedCount} riwayat tagihan yang sudah lunas.");
    }

    /**
     * Verifikasi & Setujui Permohonan Sewa Kamar
     */
    public function approveApplication(RoomApplication $application): RedirectResponse
    {
        if ($application->room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status !== 'menunggu') {
            return back()->with('error', 'Permohonan ini sudah tidak berstatus menunggu verifikasi.');
        }

        $room = $application->room;
        $applicant = $application->user;

        // Pastikan kamar masih berstatus tersedia
        if ($room->status !== 'tersedia') {
            return back()->with('error', 'Kamar ini telah terisi.');
        }

        // Setujui permohonan ini
        $application->update(['status' => 'disetujui']);

        // Batalkan / tolak permohonan lain yang mengantre di kamar yang sama
        RoomApplication::where('room_id', $room->id)
            ->where('id', '!=', $application->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'ditolak', 'catatan' => 'Kamar telah terisi oleh penyewa lain yang diverifikasi pemilik.']);

        // Otomatis reset daftar tagihan kamar ketika penghuni baru masuk
        Billing::where('room_id', $room->id)->delete();

        // Update kamar & user
        $room->update([
            'status' => 'terisi',
            'user_id' => $applicant->id,
        ]);

        $applicant->update([
            'current_room_id' => $room->id,
        ]);

        // Buat tagihan sewa awal yang bersih untuk penghuni baru
        Billing::create([
            'room_id' => $room->id,
            'user_id' => $applicant->id,
            'jenis_tagihan' => 'sewa',
            'nominal' => $room->harga_bulanan,
            'status' => 'belum_lunas',
            'jatuh_tempo' => now()->addDays(3),
            'keterangan' => 'Sewa Bulan Pertama',
        ]);

        return back()->with('status', "Verifikasi berhasil! {$applicant->name} resmi disetujui sebagai penghuni {$room->nomor_kamar} di {$room->kost->nama_kost}.");
    }

    /**
     * Tolak Permohonan Sewa Kamar
     */
    public function rejectApplication(RoomApplication $application, Request $request): RedirectResponse
    {
        if ($application->room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status !== 'menunggu') {
            return back()->with('error', 'Permohonan ini sudah tidak berstatus menunggu verifikasi.');
        }

        $application->update([
            'status' => 'ditolak',
            'catatan' => $request->input('catatan', 'Permohonan ditolak oleh pemilik kost.'),
        ]);

        return back()->with('status', "Permohonan menempati kamar dari {$application->user->name} telah ditolak.");
    }

    public function updateTicketStatus(MaintenanceTicket $ticket, Request $request): RedirectResponse
    {
        if ($ticket->room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $ticket->update($validated);

        return back()->with('status', 'Status komplain / perbaikan berhasil diperbarui.');
    }

    public function storeKost(Request $request): RedirectResponse
    {
        // Normalisasi koordinat: ganti koma dengan titik jika ada, atau fallback jika kosong
        $rawLat = $request->input('latitude');
        $rawLng = $request->input('longitude');

        $lat = ($rawLat !== null && trim($rawLat) !== '') ? str_replace(',', '.', trim($rawLat)) : '5.23120000';
        $lng = ($rawLng !== null && trim($rawLng) !== '') ? str_replace(',', '.', trim($rawLng)) : '97.06150000';

        $request->merge([
            'latitude' => $lat,
            'longitude' => $lng,
        ]);

        $validated = $request->validate([
            'nama_kost' => 'required|string|max:150',
            'tipe_kost' => 'required|in:putra,putri',
            'alamat' => 'required|string|max:500',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'deskripsi' => 'nullable|string|max:2000',
            'no_hp' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'foto_ktp' => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
            'foto_selfie_ktp' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'bukti_kepemilikan' => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
        ]);

        $validated['latitude'] = ! empty($validated['latitude']) ? (float) $validated['latitude'] : 5.23120000;
        $validated['longitude'] = ! empty($validated['longitude']) ? (float) $validated['longitude'] : 97.06150000;
        $validated['user_id'] = Auth::id();
        $validated['is_verified'] = false;
        $validated['catatan_verifikasi'] = 'Menunggu pemeriksaan berkas KTP, selfie pemegang KTP & bukti kepemilikan oleh Admin Unimal.';

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kosts', 'public');
        }

        $validated['foto_ktp'] = $request->file('foto_ktp')->store('kyc/ktp', 'local');
        $validated['foto_selfie_ktp'] = $request->file('foto_selfie_ktp')->store('kyc/selfie', 'local');
        $validated['bukti_kepemilikan'] = $request->file('bukti_kepemilikan')->store('kyc/kepemilikan', 'local');

        $facilities = $validated['facilities'] ?? [];
        unset($validated['facilities']);

        $kost = Kost::create($validated);

        if (! empty($facilities)) {
            $kost->facilities()->sync($facilities);
        }

        return back()->with('status', "Kost \"{$kost->nama_kost}\" berhasil didaftarkan! Berkas KTP & bukti kepemilikan sedang menunggu verifikasi Admin Unimal sebelum tampil di peta.");
    }

    public function updateKostFoto(Kost $kost, Request $request): RedirectResponse
    {
        if ($kost->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        // Hapus foto lama jika ada
        if ($kost->foto && Storage::disk('public')->exists($kost->foto)) {
            Storage::disk('public')->delete($kost->foto);
        }

        $path = $request->file('foto')->store('kosts', 'public');
        $kost->update(['foto' => $path]);

        return back()->with('status', 'Foto kost berhasil diperbarui.');
    }

    /**
     * Edit Info Kost (nama, alamat, no_hp, deskripsi, koordinat, tipe, foto)
     */
    public function updateKost(Kost $kost, Request $request): RedirectResponse
    {
        if ($kost->user_id !== Auth::id()) {
            abort(403);
        }

        $rawLat = $request->input('latitude');
        $rawLng = $request->input('longitude');

        $lat = ($rawLat !== null && trim($rawLat) !== '') ? str_replace(',', '.', trim($rawLat)) : (string) $kost->latitude;
        $lng = ($rawLng !== null && trim($rawLng) !== '') ? str_replace(',', '.', trim($rawLng)) : (string) $kost->longitude;

        $request->merge([
            'latitude' => $lat,
            'longitude' => $lng,
        ]);

        $validated = $request->validate([
            'nama_kost' => 'required|string|max:150',
            'tipe_kost' => 'required|in:putra,putri',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'nullable|string|max:30',
            'deskripsi' => 'nullable|string|max:2000',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'foto_ktp' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
            'foto_selfie_ktp' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'bukti_kepemilikan' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
        ]);

        $validated['latitude'] = ! empty($validated['latitude']) ? (float) $validated['latitude'] : $kost->latitude;
        $validated['longitude'] = ! empty($validated['longitude']) ? (float) $validated['longitude'] : $kost->longitude;

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($kost->foto && Storage::disk('public')->exists($kost->foto)) {
                Storage::disk('public')->delete($kost->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kosts', 'public');
        } else {
            unset($validated['foto']);
        }

        if ($request->hasFile('foto_ktp')) {
            if ($kost->foto_ktp && ! str_starts_with($kost->foto_ktp, 'kyc/samples/') && Storage::disk('local')->exists($kost->foto_ktp)) {
                Storage::disk('local')->delete($kost->foto_ktp);
            }
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('kyc/ktp', 'local');
        } else {
            unset($validated['foto_ktp']);
        }

        if ($request->hasFile('foto_selfie_ktp')) {
            if ($kost->foto_selfie_ktp && ! str_starts_with($kost->foto_selfie_ktp, 'kyc/samples/') && Storage::disk('local')->exists($kost->foto_selfie_ktp)) {
                Storage::disk('local')->delete($kost->foto_selfie_ktp);
            }
            $validated['foto_selfie_ktp'] = $request->file('foto_selfie_ktp')->store('kyc/selfie', 'local');
        } else {
            unset($validated['foto_selfie_ktp']);
        }

        if ($request->hasFile('bukti_kepemilikan')) {
            if ($kost->bukti_kepemilikan && ! str_starts_with($kost->bukti_kepemilikan, 'kyc/samples/') && Storage::disk('local')->exists($kost->bukti_kepemilikan)) {
                Storage::disk('local')->delete($kost->bukti_kepemilikan);
            }
            $validated['bukti_kepemilikan'] = $request->file('bukti_kepemilikan')->store('kyc/kepemilikan', 'local');
        } else {
            unset($validated['bukti_kepemilikan']);
        }

        $facilities = $validated['facilities'] ?? null;
        unset($validated['facilities']);

        $kost->update($validated);

        if ($facilities !== null) {
            $kost->facilities()->sync($facilities);
        }

        return back()->with('status', "Info kost \"{$kost->nama_kost}\" berhasil diperbarui.");
    }

    /**
     * Edit Info Kamar (nomor, harga, deskripsi)
     */
    public function updateRoom(Room $room, Request $request): RedirectResponse
    {
        if ($room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:50',
            'harga_bulanan' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $room->update($validated);

        return back()->with('status', "Info kamar \"{$room->nomor_kamar}\" berhasil diperbarui.");
    }

    /**
     * Hapus Kamar (hanya jika tidak sedang dihuni)
     */
    public function destroyRoom(Room $room): RedirectResponse
    {
        if ($room->kost->user_id !== Auth::id()) {
            abort(403);
        }

        if ($room->status === 'terisi') {
            return back()->with('error', 'Kamar tidak dapat dihapus karena masih dihuni oleh penghuni aktif.');
        }

        $room->delete();

        return back()->with('status', 'Kamar berhasil dihapus dari daftar.');
    }
}

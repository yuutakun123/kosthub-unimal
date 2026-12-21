<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalPencariPutra = User::where('role', 'pencari')->where('gender', 'putra')->count();
        $totalPencariPutri = User::where('role', 'pencari')->where('gender', 'putri')->count();
        $totalPemilik = User::where('role', 'pemilik')->count();

        $totalKosts = Kost::count();
        $kostPutra = Kost::where('tipe_kost', 'putra')->count();
        $kostPutri = Kost::where('tipe_kost', 'putri')->count();

        $totalRooms = Room::count();
        $roomsTersedia = Room::where('status', 'tersedia')->count();
        $roomsTerisi = Room::where('status', 'terisi')->count();

        $totalTiket = MaintenanceTicket::count();
        $tiketPending = MaintenanceTicket::where('status', 'menunggu')->count();

        $allKosts = Kost::with(['user', 'rooms', 'facilities'])->latest()->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalPencariPutra',
            'totalPencariPutri',
            'totalPemilik',
            'totalKosts',
            'kostPutra',
            'kostPutri',
            'totalRooms',
            'roomsTersedia',
            'roomsTerisi',
            'totalTiket',
            'tiketPending',
            'allKosts'
        ));
    }

    public function toggleVerification(Request $request, Kost $kost): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_verifikasi' => 'nullable|string|max:500',
        ]);

        $newStatus = ! $kost->is_verified;
        $note = isset($validated['catatan_verifikasi']) ? trim($validated['catatan_verifikasi']) : '';

        if ($note === '') {
            $note = $newStatus
                ? 'Berkas KTP & bukti kepemilikan telah diverifikasi oleh Admin Unimal.'
                : 'Verifikasi ditangguhkan oleh Admin Unimal.';
        }

        $kost->update([
            'is_verified' => $newStatus,
            'catatan_verifikasi' => $note,
        ]);

        return back()->with('status', 'Status verifikasi kost berhasil diperbarui.');
    }

    public function showKycDocument(Kost $kost, string $type): Response
    {
        if (! in_array($type, ['ktp', 'selfie', 'kepemilikan'], true)) {
            abort(404);
        }

        $path = match ($type) {
            'ktp' => $kost->foto_ktp,
            'selfie' => $kost->foto_selfie_ktp,
            'kepemilikan' => $kost->bukti_kepemilikan,
        };

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->response($path);
    }
}

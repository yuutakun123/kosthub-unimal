<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Kost;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KostController extends Controller
{
    /**
     * Display a listing of kosts filtered by the user's gender for Syariah compliance,
     * with support for search keyword, robot matching budget & facilities.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Kost::query()
            ->where('is_verified', true)
            ->with(['user', 'rooms', 'facilities', 'reviews']);

        // Strict Syariah By Design (Slide 8): User login strictly filtered to their gender
        if ($user && $user->gender) {
            $query->where('tipe_kost', $user->gender);
        } elseif ($request->filled('tipe') && in_array($request->tipe, ['putra', 'putri'])) {
            $query->where('tipe_kost', $request->tipe);
        }

        // Pencarian Lokasi & Nama Kost
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_kost', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        // Robot Matching: Filter Budget
        $maxBudget = $request->query('max_budget');
        if ($maxBudget) {
            $query->whereHas('rooms', function ($q) use ($maxBudget) {
                $q->where('harga_bulanan', '<=', (float) $maxBudget)
                    ->where('status', 'tersedia');
            });
        }

        // Robot Matching: Filter Fasilitas Wajib
        $selectedFacilities = (array) $request->query('facilities', []);
        if (! empty($selectedFacilities)) {
            foreach ($selectedFacilities as $facilityId) {
                $query->whereHas('facilities', function ($q) use ($facilityId) {
                    $q->where('facilities.id', $facilityId);
                });
            }
        }

        $kosts = $query->latest()->get();
        $allFacilities = Facility::all();

        return view('kost.katalog', compact(
            'kosts',
            'user',
            'allFacilities',
            'maxBudget',
            'selectedFacilities'
        ));
    }

    /**
     * Display the detail page for a single kost, with rooms, facilities, and reviews.
     */
    public function show(Kost $kost): View
    {
        $user = Auth::user();

        if (! $kost->is_verified && (! $user || (! $user->isAdmin() && $user->id !== $kost->user_id))) {
            abort(404);
        }

        if ($user && $user->isPencari() && $user->gender && $kost->tipe_kost !== $user->gender) {
            abort(403, 'Akses ditolak: Kost ini tidak sesuai dengan kategori Syariah gender akun Anda.');
        }

        $kost->load(['user', 'rooms', 'facilities', 'reviews.user']);

        // Check if authenticated pencari already reviewed this kost
        $hasReviewed = $user
            ? Review::where('kost_id', $kost->id)->where('user_id', $user->id)->exists()
            : false;

        return view('kost.show', compact('kost', 'user', 'hasReviewed'));
    }

    /**
     * Store a new review for a kost from a pencari.
     */
    public function storeReview(Request $request, Kost $kost): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isPencari()) {
            abort(403, 'Hanya akun Pencari / Penghuni kost yang dapat memberikan ulasan.');
        }

        if (! $kost->is_verified) {
            abort(404);
        }

        if ($user->gender && $kost->tipe_kost !== $user->gender) {
            abort(403, 'Akses ditolak: Kost ini tidak sesuai dengan kategori Syariah gender akun Anda.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        // Prevent double reviews
        $alreadyReviewed = Review::where('kost_id', $kost->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk kost ini.');
        }

        Review::create([
            'kost_id' => $kost->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('status', 'Ulasan kamu berhasil dikirim! Terima kasih. 🌟');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Kost;
use App\Models\MaintenanceTicket;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoommatePost;
use App\Models\User;
use Illuminate\Contracts\View\View;

class PresentationController extends Controller
{
    /**
     * Display the interactive in-app web presentation deck with real database metrics.
     */
    public function __invoke(): View
    {
        $totalKosts = Kost::where('is_verified', true)->count();
        $totalKostsAll = Kost::count();
        $kostPutra = Kost::where('is_verified', true)->where('tipe_kost', 'putra')->count();
        $kostPutri = Kost::where('is_verified', true)->where('tipe_kost', 'putri')->count();

        $totalRooms = Room::whereHas('kost', function ($q) {
            $q->where('is_verified', true);
        })->count();

        $totalKamarKosong = Room::where('status', 'tersedia')
            ->whereHas('kost', function ($q) {
                $q->where('is_verified', true);
            })
            ->count();

        $totalKamarTerisi = Room::where('status', 'terisi')
            ->whereHas('kost', function ($q) {
                $q->where('is_verified', true);
            })
            ->count();

        $totalUsers = User::count();
        $totalReviews = Review::count();
        $totalRoommates = RoommatePost::count();
        $totalFacilities = Facility::count();
        $totalTickets = MaintenanceTicket::count();

        $featuredKosts = Kost::where('is_verified', true)
            ->with(['rooms', 'facilities', 'reviews'])
            ->latest()
            ->take(3)
            ->get();

        $sampleKost = $featuredKosts->first();

        return view('presentation.index', compact(
            'totalKosts',
            'totalKostsAll',
            'kostPutra',
            'kostPutri',
            'totalRooms',
            'totalKamarKosong',
            'totalKamarTerisi',
            'totalUsers',
            'totalReviews',
            'totalRoommates',
            'totalFacilities',
            'totalTickets',
            'featuredKosts',
            'sampleKost',
        ));
    }
}

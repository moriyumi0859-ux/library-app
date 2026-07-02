<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['book', 'user'])
            ->whereIn('status', ['予約中', '貸出可能'])
            ->orderBy('reserved_at')
            ->paginate(20);

        return view('admin.reservations.index', compact('reservations'));
    }
}
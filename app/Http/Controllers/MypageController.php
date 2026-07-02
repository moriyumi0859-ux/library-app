<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MypageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 貸出中・延滞の本
        $loans = $user->loans()
            ->whereIn('status', ['貸出中', '延滞'])
            ->with('book')
            ->orderBy('due_date')
            ->get();

        // 予約中の本
        $reservations = $user->reservations()
            ->where('status', '予約中')
            ->with('book')
            ->orderBy('reserved_at')
            ->get();

        return view('mypage', compact('loans', 'reservations'));
    }
}
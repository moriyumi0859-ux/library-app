<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    // 予約する
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        // 同じ本をすでに予約していないか確認
        $already = Reservation::where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->where('status', '予約中')
            ->exists();

        if ($already) {
            return back()->with('error', 'この本はすでに予約済みです。');
        }

        Reservation::create([
            'user_id'     => Auth::id(),
            'book_id'     => $request->book_id,
            'reserved_at' => now(),
            'status'      => '予約中',
        ]);

        return redirect()->route('mypage')->with('success', '予約が完了しました。');
    }

    // 予約キャンセル
    public function destroy(Reservation $reservation)
    {
        // 自分の予約かチェック
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->update(['status' => 'キャンセル']);

        return redirect()->route('mypage')->with('success', '予約をキャンセルしました。');
    }
}
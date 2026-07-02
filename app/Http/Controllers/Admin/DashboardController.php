<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        // 貸出中の冊数
        $loaningCount = Loan::where('status', '貸出中')->count();

        // 延滞中の冊数
        $overdueCount = Loan::where('status', '延滞')->count();

        // 予約中の件数
        $reservationCount = Reservation::where('status', '予約中')->count();

        // 蔵書総数
        $bookCount = Book::count();

        return view('admin.dashboard', compact(
            'loaningCount',
            'overdueCount',
            'reservationCount',
            'bookCount'
        ));
    }
}
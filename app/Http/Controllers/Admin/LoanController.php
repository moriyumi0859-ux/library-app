<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // 貸出一覧
    public function index()
    {
        $loans = Loan::with(['book', 'user'])
            ->whereIn('status', ['貸出中', '延滞'])
            ->orderBy('due_date')
            ->paginate(20);

        $books = Book::where('available_count', '>', 0)->orderBy('title')->get();
        $users = User::orderBy('name')->get();

        return view('admin.loans.index', compact('loans', 'books', 'users'));
    }

    // 貸出処理
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_count <= 0) {
            return back()->with('error', 'この本は現在貸出できません。');
        }

        // 貸出期間は2週間
        Loan::create([
            'user_id'   => $request->user_id,
            'book_id'   => $request->book_id,
            'loan_date' => now(),
            'due_date'  => now()->addDays(14),
            'status'    => '貸出中',
        ]);

        // 在庫を1冊減らす
        $book->decrement('available_count');

        return redirect()->route('admin.loans.index')->with('success', '貸出処理が完了しました。');
    }

    // 返却処理
    public function return(Loan $loan)
    {
        $loan->update([
            'return_date' => now(),
            'status'      => '返却済み',
        ]);

        // 在庫を1冊増やす
        $loan->book->increment('available_count');

        // 予約者がいれば次の予約者に通知（ステータスを更新）
        $nextReservation = $loan->book->reservations()
            ->where('status', '予約中')
            ->orderBy('reserved_at')
            ->first();

        if ($nextReservation) {
            $nextReservation->update(['status' => '貸出可能']);
        }

        return redirect()->route('admin.loans.index')->with('success', '返却処理が完了しました。');
    }

    // 延滞者一覧
    public function overdue()
    {
        // 返却期限を過ぎているのに返却されていないものを延滞に更新
        Loan::where('status', '貸出中')
            ->where('due_date', '<', now())
            ->update(['status' => '延滞']);

        $loans = Loan::with(['book', 'user'])
            ->where('status', '延滞')
            ->orderBy('due_date')
            ->get();

        return view('admin.loans.overdue', compact('loans'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 蔵書一覧・検索
    public function index(Request $request)
    {
        $query = Book::query();

        // キーワード検索（タイトルまたは著者）
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('author', 'like', "%{$keyword}%");
            });
        }

        $books = $query->orderBy('title')->paginate(10);

        return view('books.index', compact('books'));
    }

    // 本の詳細
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }
}
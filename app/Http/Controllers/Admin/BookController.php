<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 蔵書一覧
    public function index()
    {
        $books = Book::orderBy('title')->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    // 登録フォーム
    public function create()
    {
        return view('admin.books.create');
    }

    // 登録処理
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'isbn'        => 'required|string|unique:books,isbn',
            'total_count' => 'required|integer|min:1',
        ]);

        Book::create([
            'title'           => $request->title,
            'author'          => $request->author,
            'isbn'            => $request->isbn,
            'total_count'     => $request->total_count,
            'available_count' => $request->total_count, // 最初は全冊貸出可能
        ]);

        return redirect()->route('admin.books.index')->with('success', '蔵書を登録しました。');
    }

    // 編集フォーム
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    // 更新処理
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => 'required|string|unique:books,isbn,' . $book->id,
        ]);

        $book->update([
            'title'  => $request->title,
            'author' => $request->author,
            'isbn'   => $request->isbn,
        ]);

        return redirect()->route('admin.books.index')->with('success', '蔵書を更新しました。');
    }

    // 削除処理
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', '蔵書を削除しました。');
    }
}
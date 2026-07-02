<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書貸出管理システム</h1>
        <div class="text-sm">
            @auth
                {{ Auth::user()->name }} さん ｜
                <a href="{{ route('mypage') }}" class="text-blue-600">マイページ</a>
            @else
                <a href="{{ route('login') }}" class="text-blue-600">ログイン</a>
            @endauth
        </div>
    </header>

    <main class="max-w-2xl mx-auto py-8 px-4">
        <a href="{{ route('books.index') }}" class="text-sm text-blue-600 hover:underline">
            ← 蔵書一覧に戻る
        </a>

        <div class="bg-white rounded shadow p-6 mt-4">
            <h2 class="text-xl font-bold mb-4">{{ $book->title }}</h2>

            <table class="w-full text-sm mb-6">
                <tr class="border-b">
                    <th class="text-left py-2 pr-4 text-gray-500 w-32">著者</th>
                    <td class="py-2">{{ $book->author }}</td>
                </tr>
                <tr class="border-b">
                    <th class="text-left py-2 pr-4 text-gray-500">ISBN</th>
                    <td class="py-2">{{ $book->isbn }}</td>
                </tr>
                <tr class="border-b">
                    <th class="text-left py-2 pr-4 text-gray-500">総冊数</th>
                    <td class="py-2">{{ $book->total_count }}冊</td>
                </tr>
                <tr>
                    <th class="text-left py-2 pr-4 text-gray-500">貸出可能数</th>
                    <td class="py-2">
                        @if ($book->available_count > 0)
                            <span class="text-green-600 font-medium">{{ $book->available_count }}冊</span>
                        @else
                            <span class="text-red-500 font-medium">貸出中（在庫なし）</span>
                        @endif
                    </td>
                </tr>
            </table>

            {{-- 予約ボタン（ログイン済みかつ在庫なしの場合のみ表示） --}}
            @auth
                @if ($book->available_count == 0)
                    <form method="POST" action="{{ route('reservations.store') }}">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button type="submit"
                            class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-400 text-sm">
                            予約する
                        </button>
                    </form>
                @else
                    <p class="text-sm text-gray-500">貸出は窓口でお申し込みください。</p>
                @endif
            @else
                <p class="text-sm text-gray-500">
                    予約するには<a href="{{ route('login') }}" class="text-blue-600 hover:underline">ログイン</a>が必要です。
                </p>
            @endauth
        </div>
    </main>
</body>
</html>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>蔵書一覧</title>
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
                <a href="{{ route('login') }}" class="text-blue-600">ログイン</a> ｜
                <a href="{{ route('register') }}" class="text-blue-600">会員登録</a>
            @endauth
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-8 px-4">
        <h2 class="text-xl font-bold mb-4">蔵書一覧</h2>

        <form method="GET" action="{{ route('books.index') }}" class="mb-6 flex gap-2">
            <input type="text" name="keyword" value="{{ request('keyword') }}"
                placeholder="タイトル・著者で検索"
                class="border rounded px-3 py-2 text-sm w-full max-w-sm">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-500">
                検索
            </button>
            @if(request('keyword'))
                <a href="{{ route('books.index') }}"
                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-400">
                    クリア
                </a>
            @endif
        </form>

        <p class="text-sm text-gray-500 mb-3">{{ $books->total() }} 件</p>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-left">著者</th>
                        <th class="px-4 py-3 text-center">貸出可能数</th>
                        <th class="px-4 py-3 text-center">詳細</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $book->title }}</td>
                            <td class="px-4 py-3">{{ $book->author }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($book->available_count > 0)
                                    <span class="text-green-600 font-medium">{{ $book->available_count }}冊</span>
                                @else
                                    <span class="text-red-500">貸出中</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('books.show', $book) }}"
                                    class="text-blue-600 hover:underline">詳細</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                該当する本が見つかりませんでした。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $books->links() }}
        </div>
    </main>
</body>
</html>
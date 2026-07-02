<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>蔵書管理</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書管理システム［管理者］</h1>
        <div class="text-sm flex gap-6 items-center">
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">ダッシュボード</a>
            <a href="{{ route('admin.loans.index') }}" class="hover:underline">貸出管理</a>
            <a href="{{ route('admin.loans.overdue') }}" class="hover:underline">延滞一覧</a>
            <a href="{{ route('admin.reservations.index') }}" class="hover:underline">予約管理</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="hover:underline">ログアウト</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-8 px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">蔵書管理</h2>
            <a href="{{ route('admin.books.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-500">
                ＋ 新規登録
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-left">著者</th>
                        <th class="px-4 py-3 text-center">総冊数</th>
                        <th class="px-4 py-3 text-center">貸出可能数</th>
                        <th class="px-4 py-3 text-center">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $book->title }}</td>
                            <td class="px-4 py-3">{{ $book->author }}</td>
                            <td class="px-4 py-3 text-center">{{ $book->total_count }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($book->available_count > 0)
                                    <span class="text-green-600">{{ $book->available_count }}</span>
                                @else
                                    <span class="text-red-500">0（貸出中）</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center flex gap-3 justify-center">
                                <a href="{{ route('admin.books.edit', $book) }}"
                                    class="text-blue-600 hover:underline">編集</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline"
                                        onclick="return confirm('削除しますか？')">削除</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                                蔵書が登録されていません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $books->links() }}</div>
    </main>
</body>
</html>
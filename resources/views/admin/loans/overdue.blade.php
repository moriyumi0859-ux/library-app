<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>延滞者一覧</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書管理システム［管理者］</h1>
        <div class="text-sm flex gap-6 items-center">
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">ダッシュボード</a>
            <a href="{{ route('admin.books.index') }}" class="hover:underline">蔵書管理</a>
            <a href="{{ route('admin.loans.index') }}" class="hover:underline">貸出管理</a>
            <a href="{{ route('admin.reservations.index') }}" class="hover:underline">予約管理</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="hover:underline">ログアウト</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-8 px-4">
        <h2 class="text-xl font-bold mb-6">延滞者一覧</h2>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">会員名</th>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-center">返却期限</th>
                        <th class="px-4 py-3 text-center">延滞日数</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loan->user->name }}</td>
                            <td class="px-4 py-3">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-center text-red-500">
                                {{ $loan->due_date->format('Y/m/d') }}
                            </td>
                            <td class="px-4 py-3 text-center text-red-500 font-medium">
                                {{ $loan->due_date->diffInDays(now()) }}日
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                延滞者はいません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
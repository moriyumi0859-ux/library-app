<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>予約管理</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書管理システム［管理者］</h1>
        <div class="text-sm flex gap-6 items-center">
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">ダッシュボード</a>
            <a href="{{ route('admin.books.index') }}" class="hover:underline">蔵書管理</a>
            <a href="{{ route('admin.loans.index') }}" class="hover:underline">貸出管理</a>
            <a href="{{ route('admin.loans.overdue') }}" class="hover:underline">延滞一覧</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="hover:underline">ログアウト</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-8 px-4">
        <h2 class="text-xl font-bold mb-6">予約管理</h2>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">会員名</th>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-center">予約日時</th>
                        <th class="px-4 py-3 text-center">状態</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($reservations as $reservation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $reservation->user->name }}</td>
                            <td class="px-4 py-3">{{ $reservation->book->title }}</td>
                            <td class="px-4 py-3 text-center">
                                {{ $reservation->reserved_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($reservation->status === '貸出可能')
                                    <span class="text-green-600 font-medium">貸出可能</span>
                                @else
                                    <span class="text-yellow-500">予約中</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                予約はありません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $reservations->links() }}</div>
    </main>
</body>
</html>
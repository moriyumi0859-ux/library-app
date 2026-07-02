<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>貸出管理</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書管理システム［管理者］</h1>
        <div class="text-sm flex gap-6 items-center">
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">ダッシュボード</a>
            <a href="{{ route('admin.books.index') }}" class="hover:underline">蔵書管理</a>
            <a href="{{ route('admin.loans.overdue') }}" class="hover:underline">延滞一覧</a>
            <a href="{{ route('admin.reservations.index') }}" class="hover:underline">予約管理</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="hover:underline">ログアウト</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-8 px-4">
        <h2 class="text-xl font-bold mb-6">貸出管理</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-600 px-4 py-3 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- 貸出処理フォーム --}}
        <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="font-bold mb-4">新規貸出</h3>
            <form method="POST" action="{{ route('admin.loans.store') }}" class="flex gap-3 flex-wrap">
                @csrf
                <select name="user_id" class="border rounded px-3 py-2 text-sm" required>
                    <option value="">会員を選択</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <select name="book_id" class="border rounded px-3 py-2 text-sm" required>
                    <option value="">本を選択（貸出可能）</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}">{{ $book->title }}</option>
                    @endforeach
                </select>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-500">
                    貸出処理
                </button>
            </form>
        </div>

        {{-- 貸出中一覧 --}}
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">会員名</th>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-center">貸出日</th>
                        <th class="px-4 py-3 text-center">返却期限</th>
                        <th class="px-4 py-3 text-center">状態</th>
                        <th class="px-4 py-3 text-center">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loan->user->name }}</td>
                            <td class="px-4 py-3">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-center">{{ $loan->loan_date->format('Y/m/d') }}</td>
                            <td class="px-4 py-3 text-center">{{ $loan->due_date->format('Y/m/d') }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($loan->status === '延滞')
                                    <span class="text-red-500 font-medium">延滞</span>
                                @else
                                    <span class="text-blue-600">貸出中</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST" action="{{ route('admin.loans.return', $loan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-500"
                                        onclick="return confirm('返却処理をしますか？')">
                                        返却
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">
                                現在貸出中の本はありません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $loans->links() }}</div>
    </main>
</body>
</html>
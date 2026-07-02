<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>マイページ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">📚 図書貸出管理システム</h1>
        <div class="text-sm flex gap-4 items-center">
            <a href="{{ route('books.index') }}" class="text-blue-600">蔵書一覧</a>
            <span>{{ Auth::user()->name }} さん</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-500 hover:underline">ログアウト</button>
            </form>
        </div>
    </header>

    <main class="max-w-3xl mx-auto py-8 px-4">

        {{-- フラッシュメッセージ --}}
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

        {{-- 貸出中の本 --}}
        <h2 class="text-lg font-bold mb-3">貸出中の本</h2>
        <div class="bg-white rounded shadow overflow-hidden mb-8">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-center">返却期限</th>
                        <th class="px-4 py-3 text-center">状態</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-center">
                                {{ $loan->due_date->format('Y/m/d') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($loan->status === '延滞')
                                    <span class="text-red-500 font-medium">延滞中</span>
                                @else
                                    <span class="text-green-600">貸出中</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-400">
                                現在借りている本はありません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 予約中の本 --}}
        <h2 class="text-lg font-bold mb-3">予約中の本</h2>
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">タイトル</th>
                        <th class="px-4 py-3 text-center">予約日時</th>
                        <th class="px-4 py-3 text-center">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($reservations as $reservation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $reservation->book->title }}</td>
                            <td class="px-4 py-3 text-center">
                                {{ $reservation->reserved_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST"
                                    action="{{ route('reservations.destroy', $reservation) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-500 hover:underline text-sm"
                                        onclick="return confirm('予約をキャンセルしますか？')">
                                        キャンセル
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-400">
                                予約中の本はありません。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
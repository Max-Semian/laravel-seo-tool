@extends('layouts.app')

@section('title', 'Affiliate Stats — SBN Admin')

@section('content')
<div class="px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">📊 Affiliate Stats</h1>
        <form method="POST" action="{{ route('admin.affiliate.fetch') }}" class="inline">
            @csrf
            <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm transition">🔄 Обновить данные</button>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-900/50 border border-green-700 text-green-300 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Totals -->
    @if($totals)
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700/50">
                <div class="text-xs text-gray-400">Всего депозитов</div>
                <div class="text-2xl font-bold text-amber-400">${{ number_format($totals->total_deposit, 2) }}</div>
            </div>
            <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700/50">
                <div class="text-xs text-gray-400">Всего ставок</div>
                <div class="text-2xl font-bold text-blue-400">${{ number_format($totals->total_bet, 2) }}</div>
            </div>
            <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700/50">
                <div class="text-xs text-gray-400">Игроков</div>
                <div class="text-2xl font-bold text-white">{{ $totals->total_players }}</div>
            </div>
        </div>
    @endif

    <!-- Filters -->
    <form method="GET" class="flex flex-wrap gap-4 mb-6">
        <select name="month" onchange="this.form.submit()"
            class="bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-sm text-white">
            @foreach(['All', 'April', 'May', 'June', 'July'] as $m)
                <option value="{{ $m }}" {{ $month === $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
        <input type="text" name="affiliate_id" placeholder="Affiliate ID" value="{{ $affiliateId }}"
            class="bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-sm text-white w-40">
        <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-sm">Поиск</button>
    </form>

    <!-- Table -->
    <div class="bg-gray-800/50 rounded-xl border border-gray-700/50 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-900/50">
                <tr class="text-gray-400">
                    <th class="text-left py-3 px-4">Affiliate ID</th>
                    <th class="text-left py-3 px-4">Player ID</th>
                    <th class="text-left py-3 px-4">Страна</th>
                    <th class="text-left py-3 px-4">Месяц</th>
                    <th class="text-right py-3 px-4">Депозит ($)</th>
                    <th class="text-right py-3 px-4">Ставки ($)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats as $s)
                    <tr class="border-b border-gray-800 hover:bg-gray-700/30">
                        <td class="py-2 px-4 font-mono text-xs">{{ $s->affiliate_id }}</td>
                        <td class="py-2 px-4 font-mono text-xs text-gray-400">{{ $s->player_id }}</td>
                        <td class="py-2 px-4 text-xs">{{ $s->country }}</td>
                        <td class="py-2 px-4 text-xs text-amber-400">{{ $s->month }}</td>
                        <td class="py-2 px-4 text-right font-mono text-xs text-green-400">{{ number_format($s->deposit_sum, 2) }}</td>
                        <td class="py-2 px-4 text-right font-mono text-xs text-blue-400">{{ number_format($s->bet_sum, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $stats->links() }}
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Smart Bonus Navigator — AI-анализ бонусов казино')

@section('content')
    <!-- Hero -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-amber-900/20 via-gray-950 to-purple-900/20"></div>
        <div class="px-4 py-20 relative">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-5xl font-bold mb-4 bg-gradient-to-r from-amber-400 to-purple-400 bg-clip-text text-transparent">
                    Smart Bonus Navigator
                </h1>
                <p class="text-xl text-gray-400 mb-8">
                    AI-движок, который декомпилирует правила казино и раскрывает скрытые риски вейджера
                </p>

                <div class="grid grid-cols-3 gap-6 max-w-lg mx-auto mb-8">
                    <div class="bg-gray-800/50 rounded-xl p-4 backdrop-blur">
                        <div class="text-3xl font-bold text-white">{{ $stats['total'] }}</div>
                        <div class="text-xs text-gray-400 mt-1">Бонусов проверено</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-xl p-4 backdrop-blur">
                        <div class="text-3xl font-bold text-green-400">{{ $stats['fair'] }}</div>
                        <div class="text-xs text-gray-400 mt-1">Честных</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-xl p-4 backdrop-blur">
                        <div class="text-3xl font-bold text-red-400">{{ $stats['toxic'] }}</div>
                        <div class="text-xs text-gray-400 mt-1">Токсичных</div>
                    </div>
                </div>

                <div class="text-sm text-gray-500">
                    Payout Rate: <span class="text-amber-400 font-bold">{{ $payoutRate }}%</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured -->
    @if($featured->isNotEmpty())
    <section class="px-4 py-12">
        <h2 class="text-2xl font-bold mb-8 text-center">🏆 Избранные бонусы</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            @foreach($featured as $bonus)
                <a href="{{ route('bonuses.show', $bonus) }}"
                   class="bg-gray-800/50 rounded-xl p-6 hover:bg-gray-700/50 transition border border-gray-700/50">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-lg">{{ $bonus->translation?->bonus_name ?? $bonus->brand_name }}</span>
                        <span class="px-2 py-0.5 text-xs rounded
                            {{ $bonus->ai_status === 'fair' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                            {{ $bonus->ai_status }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-400 mb-2">{{ $bonus->bonus_amount }}</div>
                    <div class="text-xs text-gray-500">Вейджер: {{ $bonus->wager_value ?: '—' }}</div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Latest Bonuses -->
    <section class="px-4 py-12">
        <div class="flex items-center justify-between mb-8 max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold">📋 Последние бонусы</h2>
            <a href="{{ route('bonuses.index') }}" class="text-amber-400 hover:text-amber-300 text-sm">
                Все бонусы →
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 max-w-5xl mx-auto">
            @foreach($latestBonuses as $bonus)
                <a href="{{ route('bonuses.show', $bonus) }}"
                   class="bg-gray-800/30 rounded-lg p-4 hover:bg-gray-700/30 transition border border-gray-800">
                    <div class="text-xs text-gray-500 mb-1">{{ $bonus->brand_name }}</div>
                    <div class="font-semibold text-sm mb-2">{{ $bonus->translation?->bonus_name ?? $bonus->bonus_type }}</div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <span>{{ $bonus->bonus_amount }}</span>
                        <span class="px-1.5 py-0.5 rounded text-xs
                            {{ $bonus->ai_status === 'fair' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                            {{ $bonus->ai_status }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <footer class="border-t border-gray-800 py-8 text-center text-sm text-gray-500">
        Smart Bonus Navigator &mdash; AI-powered bonus analysis
    </footer>
@endsection
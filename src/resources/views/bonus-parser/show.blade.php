@extends('layouts.app')

@section('title', ($bonus->translation?->bonus_name ?? $bonus->brand_name) . ' — SBN')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <a href="{{ route('bonuses.index') }}" class="text-amber-400 hover:text-amber-300 text-sm mb-4 inline-block">← Назад</a>

    <div class="bg-gray-800/50 rounded-2xl p-8 border border-gray-700/50">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $bonus->translation?->bonus_name ?? $bonus->brand_name }}</h1>
                <p class="text-gray-400">{{ $bonus->brand_name }} · {{ $bonus->bonus_type }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-semibold
                {{ $bonus->ai_status === 'fair' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                {{ strtoupper($bonus->ai_status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-900/50 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Бонус</div>
                <div class="font-semibold">{{ $bonus->bonus_amount ?: '—' }}</div>
            </div>
            <div class="bg-gray-900/50 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Вейджер</div>
                <div class="font-semibold {{ $bonus->wager_value && $bonus->wager_value > 35 ? 'text-red-400' : 'text-green-400' }}">
                    {{ $bonus->wager_value ?: '—' }}
                </div>
            </div>
            <div class="bg-gray-900/50 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Мин. депозит</div>
                <div class="font-semibold">{{ $bonus->min_deposit ?: '—' }}</div>
            </div>
            <div class="bg-gray-900/50 rounded-xl p-4">
                <div class="text-xs text-gray-500 mb-1">Макс. вывод</div>
                <div class="font-semibold">{{ $bonus->max_cashout ?: '—' }}</div>
            </div>
        </div>

        @if($bonus->promo_code)
            <div class="mb-6 p-4 bg-amber-900/20 border border-amber-700/30 rounded-xl">
                <span class="text-xs text-amber-400">Промокод:</span>
                <span class="font-mono font-bold text-amber-300 ml-2">{{ $bonus->promo_code }}</span>
            </div>
        @endif

        @if($bonus->translation?->verdict)
            <div class="mb-6 p-4 bg-gray-900/50 rounded-xl">
                <h3 class="font-semibold mb-2">⚖️ Вердикт</h3>
                <p class="text-gray-300">{{ $bonus->translation->verdict }}</p>
            </div>
        @endif

        @if($bonus->translation?->description)
            <div class="mb-6">
                <h3 class="font-semibold mb-2">📝 Описание</h3>
                <p class="text-gray-400 leading-relaxed">{{ $bonus->translation->description }}</p>
            </div>
        @endif

        @php $terms = json_decode($bonus->translation?->terms_text ?? '[]', true); @endphp
        @if(!empty($terms))
            <div class="mb-6">
                <h3 class="font-semibold mb-2 text-red-400">⚠️ Скрытые условия</h3>
                <ul class="space-y-2">
                    @foreach($terms as $issue)
                        <li class="flex items-start gap-2 text-gray-400">
                            <span class="text-red-400 mt-0.5">•</span>
                            <span>{{ $issue }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @if($sameBrand->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl font-bold mb-6">🎰 Ещё бонусы {{ $bonus->brand_name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($sameBrand as $sb)
                    <a href="{{ route('bonuses.show', $sb) }}"
                       class="bg-gray-800/30 rounded-xl p-4 hover:bg-gray-700/30 transition border border-gray-800">
                        <div class="text-sm font-semibold mb-1">{{ $sb->translation?->bonus_name ?? $sb->bonus_type }}</div>
                        <div class="text-xs text-gray-400">{{ $sb->bonus_amount }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
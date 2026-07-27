@extends('layouts.app')

@section('title', $brand->name . ' — бонусы и аудит — SBN')

@section('content')
<div class="px-4 py-8">
    <a href="{{ route('brands.index') }}" class="text-amber-400 hover:text-amber-300 text-sm mb-4 inline-block">← Все бренды</a>

    <div class="bg-gray-800/50 rounded-2xl p-8 border border-gray-700/50 mb-8">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-4xl font-bold mb-2">{{ $brand->name }}</h1>
                @if($brand->rating)
                    <span class="text-amber-400">★ {{ $brand->rating }}</span>
                @endif
            </div>
            <div class="text-right text-sm text-gray-500">
                <div>{{ $bonuses->count() }} бонусов</div>
                <div class="text-xs mt-1">
                    Fair: <span class="text-green-400">{{ $bonuses->where('ai_status', 'fair')->count() }}</span> ·
                    Toxic: <span class="text-red-400">{{ $bonuses->where('ai_status', 'toxic')->count() }}</span>
                </div>
            </div>
        </div>
        @if($brand->ai_description)
            <p class="text-gray-400">{{ $brand->ai_description }}</p>
        @endif
    </div>

    @foreach($grouped as $category => $items)
        <section class="mb-10">
            <h2 class="text-2xl font-bold mb-4 capitalize">{{ $category ?: 'Другие' }} бонусы</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($items as $bonus)
                    <a href="{{ route('bonuses.show', $bonus) }}"
                       class="bg-gray-800/30 rounded-xl p-5 hover:bg-gray-700/30 transition border border-gray-800">
                        <div class="flex items-start justify-between mb-2">
                            <div class="font-semibold">{{ $bonus->translation?->bonus_name ?? $bonus->bonus_type }}</div>
                            <span class="px-2 py-0.5 text-xs rounded
                                {{ $bonus->ai_status === 'fair' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                {{ $bonus->ai_status }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-400 mb-1">{{ $bonus->bonus_amount }}</div>
                        <div class="text-xs text-gray-500">Вейджер: {{ $bonus->wager_value ?: '—' }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach

    @if($grouped->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-2xl mb-2">🎰</p>
            <p>У этого бренда пока нет одобренных бонусов</p>
        </div>
    @endif
</div>
@endsection
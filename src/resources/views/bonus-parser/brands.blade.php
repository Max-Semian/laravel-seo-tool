@extends('layouts.app')

@section('title', 'Бренды казино — Smart Bonus Navigator')

@section('content')
<div class="px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">🏢 Бренды казино</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($brands as $brand)
            <a href="{{ route('brands.show', $brand) }}"
               class="bg-gray-800/30 rounded-xl p-6 hover:bg-gray-700/30 transition border border-gray-800">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-bold text-lg">{{ $brand->name }}</h2>
                    <span class="text-xs text-gray-500">{{ $brand->bonuses_count }} бонусов</span>
                </div>
                @if($brand->rating)
                    <div class="text-sm text-amber-400">★ {{ $brand->rating }}</div>
                @endif
                @if($brand->ai_description)
                    <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ Str::limit($brand->ai_description, 100) }}</p>
                @endif
            </a>
        @endforeach
    </div>

    @if($brands->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-2xl mb-2">🏢</p>
            <p>Нет брендов с бонусами</p>
        </div>
    @endif
</div>
@endsection
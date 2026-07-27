@extends('layouts.app')

@section('title', 'Модерация бонусов — SBN')

@section('content')
<div class="px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">📋 Модерация бонусов</h1>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-sm transition">← Дашборд</a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-900/50 border border-green-700 text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-gray-800/50 rounded-xl border border-gray-700/50 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-900/50">
                <tr class="text-gray-400">
                    <th class="text-left py-3 px-4">Бренд</th>
                    <th class="text-left py-3 px-4">Название</th>
                    <th class="text-left py-3 px-4">Тип</th>
                    <th class="text-left py-3 px-4">Статус</th>
                    <th class="text-left py-3 px-4">AI</th>
                    <th class="text-left py-3 px-4">Featured</th>
                    <th class="text-left py-3 px-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bonuses as $b)
                    <tr class="border-b border-gray-800 hover:bg-gray-700/30">
                        <td class="py-3 px-4">{{ $b->brand_name }}</td>
                        <td class="py-3 px-4">{{ $b->translation?->bonus_name ?? $b->bonus_type }}</td>
                        <td class="py-3 px-4 text-gray-400">{{ $b->bonus_type }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 text-xs rounded 
                                {{ $b->moderation_status === 'approved' ? 'bg-green-900/50 text-green-300' : ($b->moderation_status === 'rejected' ? 'bg-red-900/50 text-red-300' : 'bg-yellow-900/50 text-yellow-300') }}">
                                {{ $b->moderation_status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 text-xs rounded 
                                {{ $b->ai_status === 'fair' ? 'bg-green-900/50 text-green-300' : 'bg-red-900/50 text-red-300' }}">
                                {{ $b->ai_status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <form method="POST" action="{{ route('admin.bonuses.toggle-featured', $b) }}" class="inline">
                                @csrf
                                <button type="submit" class="{{ $b->is_featured ? 'text-amber-400' : 'text-gray-600' }} hover:text-amber-300">
                                    {{ $b->is_featured ? '★' : '☆' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                @if($b->moderation_status !== 'approved')
                                    <form method="POST" action="{{ route('admin.bonuses.approve', $b) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 text-xs bg-green-600 hover:bg-green-500 rounded">✅</button>
                                    </form>
                                @endif
                                @if($b->moderation_status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.bonuses.reject', $b) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 text-xs bg-red-600 hover:bg-red-500 rounded">❌</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.bonuses.destroy', $b) }}" class="inline"
                                    onsubmit="return confirm('Удалить бонус?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2 py-1 text-xs bg-gray-700 hover:bg-gray-600 rounded">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $bonuses->links() }}
    </div>
</div>
@endsection
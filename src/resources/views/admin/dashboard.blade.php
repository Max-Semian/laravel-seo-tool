@extends('layouts.app')

@section('title', 'Админ-панель — SBN')

@section('content')
<div class="px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">📊 Дашборд</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.moderation') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm transition">Модерация</a>
            <a href="{{ route('admin.logout') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-sm transition">Выйти</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
            <div class="text-xs text-amber-400 font-bold uppercase mb-2">Ожидают проверки</div>
            <div class="text-4xl font-bold">{{ $pending }}</div>
        </div>
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
            <div class="text-xs text-green-400 font-bold uppercase mb-2">Одобрено</div>
            <div class="text-4xl font-bold">{{ $approved }}</div>
        </div>
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
            <div class="text-xs text-blue-400 font-bold uppercase mb-2">Всего кликов</div>
            <div class="text-4xl font-bold">{{ $totalClicks }}</div>
        </div>
    </div>

    <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
        <h2 class="text-xl font-bold mb-4">Последние бонусы</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-700">
                        <th class="text-left py-2 px-2">Бренд</th>
                        <th class="text-left py-2 px-2">Название</th>
                        <th class="text-left py-2 px-2">Статус</th>
                        <th class="text-left py-2 px-2">AI</th>
                        <th class="text-left py-2 px-2">Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent as $b)
                        <tr class="border-b border-gray-800 hover:bg-gray-700/30">
                            <td class="py-2 px-2">{{ $b->brand_name }}</td>
                            <td class="py-2 px-2">{{ $b->translation?->bonus_name ?? $b->bonus_type }}</td>
                            <td class="py-2 px-2">
                                <span class="px-2 py-0.5 text-xs rounded {{ $b->moderation_status === 'approved' ? 'bg-green-900/50 text-green-300' : ($b->moderation_status === 'rejected' ? 'bg-red-900/50 text-red-300' : 'bg-yellow-900/50 text-yellow-300') }}">
                                    {{ $b->moderation_status }}
                                </span>
                            </td>
                            <td class="py-2 px-2">
                                <span class="px-2 py-0.5 text-xs rounded {{ $b->ai_status === 'fair' ? 'bg-green-900/50 text-green-300' : 'bg-red-900/50 text-red-300' }}">
                                    {{ $b->ai_status }}
                                </span>
                            </td>
                            <td class="py-2 px-2 text-gray-400">{{ $b->created_at->format('d.m.Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
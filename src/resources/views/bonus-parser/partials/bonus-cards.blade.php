@foreach($bonuses as $bonus)
    <a href="{{ route('bonuses.show', $bonus) }}"
       class="bg-gray-800/30 rounded-lg p-4 hover:bg-gray-700/30 transition border border-gray-800">
        <div class="text-xs text-gray-500 mb-1">{{ $bonus->brand_name }}</div>
        <div class="font-semibold text-sm mb-2">{{ $bonus->translation?->bonus_name ?? $bonus->bonus_type }}</div>
        <div class="text-xs text-gray-400 mb-2">{{ $bonus->bonus_amount }}</div>
        <div class="flex items-center gap-2 text-xs">
            <span class="text-gray-500">Вейджер: {{ $bonus->wager_value ?: '—' }}</span>
            <span class="px-1.5 py-0.5 rounded
                {{ $bonus->ai_status === 'fair' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                {{ $bonus->ai_status }}
            </span>
        </div>
    </a>
@endforeach
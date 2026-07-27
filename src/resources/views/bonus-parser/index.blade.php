@extends('layouts.app')

@section('title', 'Каталог бонусов — Smart Bonus Navigator')

@section('content')
<div class="px-4 py-8" x-data="catalog()">
    <h1 class="text-3xl font-bold mb-8">📋 Каталог бонусов</h1>

    <div class="flex flex-wrap gap-4 mb-8">
        <select x-model="filters.type" @change="applyFilters()"
            class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
            <option value="">Все типы</option>
            <option value="welcome">Welcome</option>
            <option value="no-deposit">No Deposit</option>
            <option value="free-spins">Free Spins</option>
            <option value="cashback">Cashback</option>
            <option value="reload">Reload</option>
        </select>
        <select x-model="filters.status" @change="applyFilters()"
            class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
            <option value="">Все статусы</option>
            <option value="fair">Fair</option>
            <option value="toxic">Toxic</option>
        </select>
        <select x-model="filters.brand" @change="applyFilters()"
            class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
            <option value="">Все бренды</option>
            @foreach($brands as $b)
                <option value="{{ $b }}">{{ $b }}</option>
            @endforeach
        </select>
        <select x-model="filters.sort" @change="applyFilters()"
            class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
            <option value="newest">Новые</option>
            <option value="wager_asc">Вейджер ↑</option>
            <option value="wager_desc">Вейджер ↓</option>
        </select>
    </div>

    <div id="bonuses-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @include('bonus-parser.partials.bonus-cards')
    </div>

    <div class="mt-8 text-center">
        @if($bonuses->hasMorePages())
            <button @click="loadMore()" :disabled="loading"
                class="px-6 py-3 bg-amber-600 hover:bg-amber-500 rounded-lg font-semibold transition disabled:opacity-50"
                x-text="loading ? 'Загрузка...' : 'Загрузить ещё'">
            </button>
        @endif
        @if(!$bonuses->hasMorePages() && $bonuses->total() > 0)
            <p class="text-gray-500 text-sm">Показаны все бонусы ({{ $bonuses->total() }})</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function catalog() {
        return {
            loading: false,
            offset: {{ $bonuses->perPage() }},
            filters: {
                type: '{{ request('type') }}',
                status: '{{ request('status') }}',
                brand: '{{ request('brand') }}',
                sort: '{{ request('sort', 'newest') }}',
            },
            applyFilters() {
                const params = new URLSearchParams();
                Object.entries(this.filters).forEach(([k, v]) => { if (v) params.set(k, v); });
                window.location.href = '?' + params.toString();
            },
            async loadMore() {
                this.loading = true;
                try {
                    const params = new URLSearchParams({ offset: this.offset, ...this.filters });
                    params.set('ajax', '1');
                    const res = await fetch('?' + params.toString(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    if (data.html) {
                        document.getElementById('bonuses-grid').insertAdjacentHTML('beforeend', data.html);
                        this.offset += data.count;
                    }
                    if (data.count < 12) {
                        document.querySelector('[x-data="catalog()"] button')?.remove();
                    }
                } catch (e) {}
                this.loading = false;
            },
        };
    }
</script>
@endpush
@extends('layouts.app')

@section('title', 'AI Парсер бонусов — SBN Admin')

@section('content')
<div class="px-4 py-8" x-data="bonusParser()">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">🤖 AI Парсер бонусов</h1>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-sm transition">← Дашборд</a>
    </div>

    <div x-show="message" x-cloak class="mb-6 p-4 rounded" :class="msgType === 'error' ? 'bg-red-900/50 border border-red-700 text-red-300' : 'bg-green-900/50 border border-green-700 text-green-300'">
        <span x-text="message"></span>
        <a x-show="resultUrl" :href="resultUrl" target="_blank" class="ml-3 underline text-amber-400">Открыть бонус →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- URL mode -->
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
            <h2 class="text-xl font-bold mb-4">🔗 Парсинг по URL</h2>
            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-1">URL страницы с бонусом</label>
                <input type="url" x-model="url" placeholder="https://casino.com/bonus/welcome"
                    class="w-full rounded-lg bg-gray-700 border border-gray-600 px-4 py-2.5 text-white focus:border-amber-500">
            </div>
            <button @click="parseUrl()" :disabled="loading"
                class="w-full py-3 bg-amber-600 hover:bg-amber-500 rounded-lg font-semibold transition disabled:opacity-50"
                x-text="loading ? 'Парсинг...' : '🚀 Запустить парсинг'">
            </button>
        </div>

        <!-- Text mode -->
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700/50">
            <h2 class="text-xl font-bold mb-4">📝 Парсинг из текста</h2>
            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-1">Вставьте текст бонусных условий</label>
                <textarea x-model="text" rows="10" placeholder="Вставьте скопированный текст условий бонуса..."
                    class="w-full rounded-lg bg-gray-700 border border-gray-600 px-4 py-2.5 text-white focus:border-amber-500 font-mono text-sm"></textarea>
            </div>
            <button @click="parseText()" :disabled="loading"
                class="w-full py-3 bg-amber-600 hover:bg-amber-500 rounded-lg font-semibold transition disabled:opacity-50"
                x-text="loading ? 'Анализ...' : '🧠 Анализировать текст'">
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bonusParser() {
        return {
            loading: false,
            url: '',
            text: '',
            message: '',
            msgType: 'info',
            resultUrl: '',
            async parseUrl() {
                if (!this.url) { this.showMsg('Введите URL', 'error'); return; }
                await this.send('url', this.url);
            },
            async parseText() {
                if (!this.text.trim()) { this.showMsg('Вставьте текст', 'error'); return; }
                await this.send('text', this.text);
            },
            async send(mode, value) {
                this.loading = true;
                this.message = '';
                this.resultUrl = '';
                try {
                    const res = await fetch('{{ route('admin.parse') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ mode, [mode === 'url' ? 'url' : 'text']: value }),
                    });
                    const data = await res.json();
                    if (data.error) { this.showMsg(data.error, 'error'); }
                    else {
                        this.showMsg(data.message, 'success');
                        this.resultUrl = data.url;
                    }
                } catch (e) { this.showMsg('Ошибка сети: ' + e.message, 'error'); }
                this.loading = false;
            },
            showMsg(msg, type) { this.message = msg; this.msgType = type; setTimeout(() => { this.message = ''; }, 8000); },
        };
    }
</script>
@endpush
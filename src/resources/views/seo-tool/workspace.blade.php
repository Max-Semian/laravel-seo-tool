@extends('layouts.app')

@section('title', 'SEO Tool — ' . $project->name)

@push('styles')
<style>
    .step-done { @apply bg-green-500; }
    .step-active { @apply bg-blue-500 animate-pulse; }
    .step-pending { @apply bg-gray-600; }
    #output-html h2 { @apply text-2xl font-bold mt-6 mb-3; }
    #output-html h3 { @apply text-xl font-semibold mt-4 mb-2; }
    #output-html p { @apply mb-3 leading-relaxed; }
    #output-html ul { @apply list-disc pl-6 mb-3; }
    #output-html ol { @apply list-decimal pl-6 mb-3; }
    #output-html table { @apply w-full border-collapse mb-4; }
    #output-html td, #output-html th { @apply border border-gray-600 px-3 py-2; }
    #output-html .faq { @apply mb-4; }
    #output-html .faq-item { @apply border-b border-gray-700 py-3; }
    #output-html .faq-item h3 { @apply font-semibold text-lg mb-1; }
</style>
@endpush

@section('content')
<div class="px-4 py-6" x-data="workspace()">
    <!-- Шапка -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('seo-tool.index') }}" class="text-amber-400 hover:text-amber-300 text-sm">← Назад</a>
            <h1 class="text-2xl font-bold text-gray-100 mt-1">{{ $project->name }}</h1>
            <p class="text-sm text-gray-400">
                Тип: <strong>{{ $project->type }}</strong> |
                Ключевое слово: <strong>{{ $project->main_keyword }}</strong> |
                Статус: <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                    {{ match($project->status) {
                        'created' => 'bg-gray-600 text-gray-200',
                        'scraped' => 'bg-yellow-900/50 text-yellow-300',
                        'structure_generated' => 'bg-blue-900/50 text-blue-300',
                        'completed' => 'bg-green-900/50 text-green-300',
                        default => 'bg-gray-600 text-gray-200',
                    } }}">
                    {{ $project->status }}
                </span>
            </p>
        </div>
        <div class="flex gap-2">
            <button @click="runScrape()" :disabled="loading"
                class="px-4 py-2 bg-yellow-600 hover:bg-yellow-500 text-white rounded-lg disabled:opacity-50 text-sm transition">
                📥 Парсинг
            </button>
            <button @click="runStructure()" :disabled="loading"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg disabled:opacity-50 text-sm transition">
                🧠 Структура
            </button>
            <button @click="runContent()" :disabled="loading"
                class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-lg disabled:opacity-50 text-sm transition">
                ✍️ Контент
            </button>
        </div>
    </div>

    <!-- Прогресс-бар -->
    <div class="bg-gray-800/50 rounded-lg p-4 mb-6 border border-gray-700/50">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                    :class="steps.scrape">1</span>
                <span class="text-sm text-gray-300">Скраппинг</span>
            </div>
            <div class="flex-1 h-1 mx-4 rounded" :class="stepLine(0)"></div>
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                    :class="steps.structure">2</span>
                <span class="text-sm text-gray-300">Структура</span>
            </div>
            <div class="flex-1 h-1 mx-4 rounded" :class="stepLine(1)"></div>
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                    :class="steps.content">3</span>
                <span class="text-sm text-gray-300">Контент</span>
            </div>
        </div>
    </div>

    <!-- Алёрт -->
    <div x-show="message" x-cloak
        class="mb-6 p-4 rounded" :class="messageType === 'error' ? 'bg-red-900/50 border border-red-700 text-red-300' : 'bg-green-900/50 border border-green-700 text-green-300'">
        <span x-text="message"></span>
    </div>

    <!-- Контент -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Левая панель -->
        <div class="space-y-6">
            @if($project->keywords_json)
            <div class="bg-gray-800/50 rounded-lg p-4 border border-gray-700/50">
                <h3 class="font-semibold text-gray-100 mb-2">🔑 Ключевые слова</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($project->keywords_json as $kw)
                        <span class="px-2 py-1 bg-blue-900/30 text-blue-300 text-xs rounded">{{ $kw }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @if($project->competitors_json)
            <div class="bg-gray-800/50 rounded-lg p-4 border border-gray-700/50">
                <h3 class="font-semibold text-gray-100 mb-2">🎯 Конкуренты</h3>
                <ul class="space-y-1">
                    @foreach($project->competitors_json as $url)
                        <li class="text-sm text-blue-400 truncate">{{ $url }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div x-show="scrapedData.length > 0" x-cloak class="bg-gray-800/50 rounded-lg p-4 border border-gray-700/50">
                <h3 class="font-semibold text-gray-100 mb-2">📄 Распарсенные данные</h3>
                <template x-for="(item, i) in scrapedData" :key="i">
                    <div class="mb-3 p-3 bg-gray-900/50 rounded text-sm">
                        <p class="font-medium text-blue-400 truncate" x-text="item.url"></p>
                        <p><strong class="text-gray-400">Title:</strong> <span class="text-gray-300" x-text="item.meta?.title"></span></p>
                        <p><strong class="text-gray-400">Chars:</strong> <span class="text-gray-300" x-text="item.total_chars"></span></p>
                    </div>
                </template>
            </div>

            @if($project->article_params)
            <div class="bg-gray-800/50 rounded-lg p-4 border border-gray-700/50">
                <h3 class="font-semibold text-gray-100 mb-2">⚙️ Параметры</h3>
                <dl class="text-sm space-y-1">
                    @foreach($project->article_params as $key => $val)
                        @if(!is_array($val))
                            <div class="flex justify-between">
                                <dt class="text-gray-400">{{ $key }}:</dt>
                                <dd class="font-medium text-gray-200">{{ $val ?: '—' }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>
            @endif
        </div>

        <!-- Правая панель: результат -->
        <div class="space-y-6">
            <div class="bg-gray-800/50 rounded-lg p-4 border border-gray-700/50">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-100">📝 Результат</h3>
                    <div class="flex gap-2">
                        <button @click="copyHtml()" class="px-3 py-1 text-xs bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition">📋 Копировать</button>
                        <button @click="downloadHtml()" class="px-3 py-1 text-xs bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition">⬇️ Скачать</button>
                    </div>
                </div>
                <div id="output-html" class="prose prose-sm max-w-none text-gray-200">
                    <p class="text-gray-500 italic" x-show="!outputHtml">Нажмите одну из кнопок выше для генерации...</p>
                    <div x-html="outputHtml"></div>
                </div>
            </div>

            <div x-show="log.length > 0" x-cloak class="bg-gray-900 text-green-400 rounded-lg p-4 font-mono text-xs max-h-60 overflow-y-auto border border-gray-700/50">
                <template x-for="(line, i) in log" :key="i">
                    <div><span x-text="'[' + (i+1) + ']'"></span> <span x-text="line"></span></div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function workspace() {
        return {
            loading: false,
            message: '',
            messageType: 'info',
            outputHtml: '',
            scrapedData: [],
            log: [],
            steps: { scrape: 'step-pending', structure: 'step-pending', content: 'step-pending' },

            init() {
                @if($project->scraped_data)
                    this.scrapedData = {{ Illuminate\Support\Js::from($project->scraped_data) }};
                    this.steps.scrape = 'step-done';
                @endif
                @if($project->structure_json)
                    this.steps.structure = 'step-done';
                @endif
                @if($project->html_content)
                    this.outputHtml = `{!! addslashes($project->html_content) !!}`;
                    this.steps.content = 'step-done';
                @endif
            },

            stepLine(index) {
                const keys = ['scrape', 'structure', 'content'];
                const s = this.steps[keys[index]];
                if (s === 'step-done') return 'bg-green-500';
                if (s === 'step-active') return 'bg-blue-500';
                return 'bg-gray-600';
            },

            async runScrape() {
                this.loading = true; this.message = '';
                this.steps.scrape = 'step-active'; this.logAdd('Начинаю парсинг конкурентов...');
                try {
                    const res = await fetch('{{ route("ajax.seo-tool.scrape", $project) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    if (data.error) { this.showMessage(data.error, 'error'); }
                    else {
                        this.scrapedData = data.scraped || [];
                        this.logAdd(`Распарсено ${this.scrapedData.length} страниц`);
                        if (data.failed?.length) this.logAdd(`Не удалось: ${data.failed.length} страниц`);
                        this.steps.scrape = 'step-done';
                        this.showMessage('Парсинг завершён!', 'success');
                    }
                } catch (e) { this.showMessage('Ошибка сети: ' + e.message, 'error'); this.steps.scrape = 'step-pending'; }
                this.loading = false;
            },

            async runStructure() {
                if (this.scrapedData.length === 0) { this.showMessage('Сначала выполните парсинг!', 'error'); return; }
                this.loading = true; this.message = '';
                this.steps.structure = 'step-active'; this.logAdd('Генерирую структуру через AI...');
                try {
                    const res = await fetch('{{ route("ajax.seo-tool.generate-structure", $project) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    if (data.error) { this.showMessage(data.error, 'error'); this.steps.structure = 'step-pending'; }
                    else {
                        this.logAdd(`Сгенерировано ${data.structure?.length || 0} разделов`);
                        this.steps.structure = 'step-done';
                        this.showMessage('Структура готова!', 'success');
                    }
                } catch (e) { this.showMessage('Ошибка сети: ' + e.message, 'error'); this.steps.structure = 'step-pending'; }
                this.loading = false;
            },

            async runContent() {
                this.loading = true; this.message = '';
                this.steps.content = 'step-active'; this.logAdd('Генерирую контент...');
                try {
                    const res = await fetch('{{ route("ajax.seo-tool.generate-content", $project) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    if (data.error) { this.showMessage(data.error, 'error'); this.steps.content = 'step-pending'; }
                    else {
                        this.outputHtml = data.html || '';
                        this.logAdd(`Сгенерировано ${data.blocks?.length || 0} блоков`);
                        this.steps.content = 'step-done';
                        this.showMessage('Контент готов!', 'success');
                    }
                } catch (e) { this.showMessage('Ошибка сети: ' + e.message, 'error'); this.steps.content = 'step-pending'; }
                this.loading = false;
            },

            copyHtml() {
                if (!this.outputHtml) return;
                navigator.clipboard.writeText(this.outputHtml).then(() => this.showMessage('HTML скопирован!', 'success'));
            },
            downloadHtml() {
                if (!this.outputHtml) return;
                const blob = new Blob([this.outputHtml], { type: 'text/html' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = '{{ $project->name }}-content.html';
                a.click();
            },
            showMessage(msg, type) { this.message = msg; this.messageType = type; setTimeout(() => { this.message = ''; }, 5000); },
            logAdd(msg) { this.log.push(msg); },
        };
    }
</script>
@endpush
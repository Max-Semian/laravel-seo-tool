<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Tool — {{ $project->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
        .step-done { @apply bg-green-500; }
        .step-active { @apply bg-blue-500 animate-pulse; }
        .step-pending { @apply bg-gray-300; }
        #output-html h2 { @apply text-2xl font-bold mt-6 mb-3; }
        #output-html h3 { @apply text-xl font-semibold mt-4 mb-2; }
        #output-html p { @apply mb-3 leading-relaxed; }
        #output-html ul { @apply list-disc pl-6 mb-3; }
        #output-html ol { @apply list-decimal pl-6 mb-3; }
        #output-html table { @apply w-full border-collapse mb-4; }
        #output-html td, #output-html th { @apply border border-gray-300 px-3 py-2; }
        #output-html .faq { @apply mb-4; }
        #output-html .faq-item { @apply border-b border-gray-200 py-3; }
        #output-html .faq-item h3 { @apply font-semibold text-lg mb-1; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="max-w-7xl mx-auto py-6 px-4" x-data="workspace()">
        <!-- Шапка -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('seo-tool.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Назад</a>
                <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $project->name }}</h1>
                <p class="text-sm text-gray-500">
                    Тип: <strong>{{ $project->type }}</strong> |
                    Ключевое слово: <strong>{{ $project->main_keyword }}</strong> |
                    Статус: <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                        {{ match($project->status) {
                            'created' => 'bg-gray-100 text-gray-800',
                            'scraped' => 'bg-yellow-100 text-yellow-800',
                            'structure_generated' => 'bg-blue-100 text-blue-800',
                            'completed' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800',
                        } }}">
                        {{ $project->status }}
                    </span>
                </p>
            </div>

            <div class="flex gap-2">
                <button @click="runScrape()" :disabled="loading"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 disabled:opacity-50 text-sm">
                    📥 Парсинг
                </button>
                <button @click="runStructure()" :disabled="loading"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50 text-sm">
                    🧠 Структура
                </button>
                <button @click="runContent()" :disabled="loading"
                    class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 disabled:opacity-50 text-sm">
                    ✍️ Контент
                </button>
            </div>
        </div>

        <!-- Прогресс-бар шагов -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                        :class="steps.scrape">1</span>
                    <span class="text-sm">Скраппинг</span>
                </div>
                <div class="flex-1 h-1 mx-4 rounded" :class="stepLine(0)"></div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                        :class="steps.structure">2</span>
                    <span class="text-sm">Структура</span>
                </div>
                <div class="flex-1 h-1 mx-4 rounded" :class="stepLine(1)"></div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                        :class="steps.content">3</span>
                    <span class="text-sm">Контент</span>
                </div>
            </div>
        </div>

        <!-- Алёрт -->
        <div x-show="message" x-cloak
            class="mb-6 p-4 rounded" :class="messageType === 'error' ? 'bg-red-100 border border-red-400 text-red-700' : 'bg-green-100 border border-green-400 text-green-700'">
            <span x-text="message"></span>
        </div>

        <!-- Содержимое -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Левая панель: информация о проекте -->
            <div class="space-y-6">
                <!-- Ключевые слова -->
                @if($project->keywords_json)
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🔑 Ключевые слова</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->keywords_json as $kw)
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">{{ $kw }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Конкуренты -->
                @if($project->competitors_json)
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🎯 Конкуренты</h3>
                    <ul class="space-y-1">
                        @foreach($project->competitors_json as $url)
                            <li class="text-sm text-blue-600 truncate">{{ $url }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Scraped data preview -->
                <div x-show="scrapedData.length > 0" x-cloak class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">📄 Распарсенные данные</h3>
                    <template x-for="(item, i) in scrapedData" :key="i">
                        <div class="mb-3 p-3 bg-gray-50 rounded text-sm">
                            <p class="font-medium text-blue-700 truncate" x-text="item.url"></p>
                            <p><strong>Title:</strong> <span x-text="item.meta?.title"></span></p>
                            <p><strong>Chars:</strong> <span x-text="item.total_chars"></span></p>
                        </div>
                    </template>
                </div>

                <!-- Параметры -->
                @if($project->article_params)
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">⚙️ Параметры</h3>
                    <dl class="text-sm space-y-1">
                        @foreach($project->article_params as $key => $val)
                            @if(!is_array($val))
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">{{ $key }}:</dt>
                                    <dd class="font-medium">{{ $val ?: '—' }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>
                @endif
            </div>

            <!-- Правая панель: результат генерации -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900">📝 Результат</h3>
                        <div class="flex gap-2">
                            <button @click="copyHtml()" class="px-3 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">📋 Копировать</button>
                            <button @click="downloadHtml()" class="px-3 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">⬇️ Скачать</button>
                        </div>
                    </div>
                    <div id="output-html" class="prose prose-sm max-w-none text-gray-800">
                        <p class="text-gray-400 italic" x-show="!outputHtml">Нажмите одну из кнопок выше для генерации...</p>
                        <div x-html="outputHtml"></div>
                    </div>
                </div>

                <!-- Лог -->
                <div x-show="log.length > 0" x-cloak class="bg-gray-900 text-green-400 rounded-lg shadow-sm p-4 font-mono text-xs max-h-60 overflow-y-auto">
                    <template x-for="(line, i) in log" :key="i">
                        <div><span x-text="'[' + (i+1) + ']'"></span> <span x-text="line"></span></div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function workspace() {
            return {
                loading: false,
                message: '',
                messageType: 'info',
                outputHtml: '',
                scrapedData: [],
                log: [],
                steps: {
                    scrape: 'step-pending',
                    structure: 'step-pending',
                    content: 'step-pending',
                },

                init() {
                    // Загружаем scraped данные, если есть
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
                    const stepKeys = ['scrape', 'structure', 'content'];
                    const current = this.steps[stepKeys[index]];
                    const next = this.steps[stepKeys[index + 1]];
                    if (current === 'step-done') return 'bg-green-500';
                    if (current === 'step-active') return 'bg-blue-500';
                    return 'bg-gray-300';
                },

                async runScrape() {
                    this.loading = true;
                    this.message = '';
                    this.steps.scrape = 'step-active';
                    this.logAdd('Начинаю парсинг конкурентов...');

                    try {
                        const res = await fetch('{{ route("ajax.seo-tool.scrape", $project) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        });
                        const data = await res.json();

                        if (data.error) {
                            this.showMessage(data.error, 'error');
                        } else {
                            this.scrapedData = data.scraped || [];
                            this.logAdd(`Распарсено ${this.scrapedData.length} страниц`);
                            if (data.failed?.length) {
                                this.logAdd(`Не удалось: ${data.failed.length} страниц`);
                            }
                            this.steps.scrape = 'step-done';
                            this.showMessage('Парсинг завершён!', 'success');
                        }
                    } catch (e) {
                        this.showMessage('Ошибка сети: ' + e.message, 'error');
                        this.steps.scrape = 'step-pending';
                    }
                    this.loading = false;
                },

                async runStructure() {
                    if (this.scrapedData.length === 0) {
                        this.showMessage('Сначала выполните парсинг конкурентов!', 'error');
                        return;
                    }
                    this.loading = true;
                    this.message = '';
                    this.steps.structure = 'step-active';
                    this.logAdd('Генерирую структуру через AI...');

                    try {
                        const res = await fetch('{{ route("ajax.seo-tool.generate-structure", $project) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        });
                        const data = await res.json();

                        if (data.error) {
                            this.showMessage(data.error, 'error');
                            this.steps.structure = 'step-pending';
                        } else {
                            const count = data.structure?.length || 0;
                            this.logAdd(`Сгенерировано ${count} разделов`);
                            this.steps.structure = 'step-done';
                            this.showMessage('Структура готова!', 'success');
                        }
                    } catch (e) {
                        this.showMessage('Ошибка сети: ' + e.message, 'error');
                        this.steps.structure = 'step-pending';
                    }
                    this.loading = false;
                },

                async runContent() {
                    this.loading = true;
                    this.message = '';
                    this.steps.content = 'step-active';
                    this.logAdd('Генерирую контент...');

                    try {
                        const res = await fetch('{{ route("ajax.seo-tool.generate-content", $project) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        });
                        const data = await res.json();

                        if (data.error) {
                            this.showMessage(data.error, 'error');
                            this.steps.content = 'step-pending';
                        } else {
                            this.outputHtml = data.html || '';
                            this.logAdd(`Сгенерировано ${data.blocks?.length || 0} блоков`);
                            this.steps.content = 'step-done';
                            this.showMessage('Контент готов!', 'success');
                        }
                    } catch (e) {
                        this.showMessage('Ошибка сети: ' + e.message, 'error');
                        this.steps.content = 'step-pending';
                    }
                    this.loading = false;
                },

                copyHtml() {
                    if (!this.outputHtml) return;
                    navigator.clipboard.writeText(this.outputHtml).then(() => {
                        this.showMessage('HTML скопирован в буфер!', 'success');
                    });
                },

                downloadHtml() {
                    if (!this.outputHtml) return;
                    const blob = new Blob([this.outputHtml], { type: 'text/html' });
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = '{{ $project->name }}-content.html';
                    a.click();
                },

                showMessage(msg, type) {
                    this.message = msg;
                    this.messageType = type;
                    setTimeout(() => { this.message = ''; }, 5000);
                },

                logAdd(msg) {
                    this.log.push(msg);
                },
            };
        }
    </script>
</body>
</html>
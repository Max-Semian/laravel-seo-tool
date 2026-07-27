<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Tool — Управление проектами</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-active { @apply border-blue-500 text-blue-600; }
        .tab-inactive { @apply border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="max-w-7xl mx-auto py-8 px-4" x-data="seoTool()">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">🔧 SEO Content Tool</h1>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Форма создания проекта -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Создать новый проект</h2>

            <form method="POST" action="{{ route('seo-tool.store') }}">
                @csrf

                <!-- Тип проекта -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Тип проекта</label>
                    <div class="flex gap-4">
                        @foreach(['article' => '📝 Статья', 'rewrite' => '✏️ Рерайт', 'linkbuilding' => '🔗 Линкбилдинг'] as $val => $label)
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="{{ $val }}"
                                    x-model="projectType"
                                    class="form-radio h-4 w-4 text-blue-600"
                                    {{ $loop->first ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Основные поля -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Название проекта</label>
                        <input type="text" name="name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Главное ключевое слово</label>
                        <input type="text" name="main_keyword"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Гео</label>
                        <select name="geo"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="global">global</option>
                            <option value="ru">Россия</option>
                            <option value="kz">Казахстан</option>
                            <option value="by">Беларусь</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Язык</label>
                        <select name="language"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="ru">Русский</option>
                            <option value="en">English</option>
                        </select>
                    </div>
                </div>

                <!-- === ARTICLE FIELDS === -->
                <div x-show="projectType === 'article'" x-cloak>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-4 bg-blue-50 rounded">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Целевое кол-во символов</label>
                            <input type="number" name="target_chars" value="5000"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Кол-во блоков (разделов)</label>
                            <input type="number" name="target_blocks" value="10"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Символов на блок</label>
                            <input type="number" name="chars_per_block" value="3000"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div class="flex items-end gap-4">
                            @foreach(['inc_tables' => 'Таблицы', 'inc_lists' => 'Списки', 'inc_ol' => 'Нумер.', 'inc_faq' => 'FAQ'] as $val => $label)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="{{ $val }}"
                                        class="form-checkbox h-4 w-4 text-blue-600 rounded">
                                    <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ключевые слова (по одному на строку)</label>
                            <textarea name="keywords_list" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">URL конкурентов (по одному на строку)</label>
                            <textarea name="competitors" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Промпт (общий)</label>
                        <textarea name="prompt_general" rows="2"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Specific keywords with density -->
                    <div class="mb-4" x-data="{ kws: [{ key: '', density: '' }] }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ключевые слова с плотностью (%)</label>
                        <template x-for="(kw, i) in kws" :key="i">
                            <div class="flex gap-2 mb-2">
                                <input type="text" :name="'kw_key[' + i + ']'" x-model="kw.key" placeholder="Ключевое слово"
                                    class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <input type="number" :name="'kw_density[' + i + ']'" x-model="kw.density" placeholder="%"
                                    class="w-24 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <button type="button" @click="kws.splice(i, 1)" class="text-red-500 hover:text-red-700">✕</button>
                            </div>
                        </template>
                        <button type="button" @click="kws.push({ key: '', density: '' })"
                            class="text-sm text-blue-600 hover:text-blue-800">+ Добавить ключевое слово</button>
                    </div>
                </div>

                <!-- === REWRITE FIELDS === -->
                <div x-show="projectType === 'rewrite'" x-cloak>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">URL существующей статьи</label>
                        <input type="url" name="existing_url"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Существующий контент</label>
                        <textarea name="existing_content" rows="10"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                </div>

                <!-- === LINKBUILDING FIELDS === -->
                <div x-show="projectType === 'linkbuilding'" x-cloak>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Анкор</label>
                            <input type="text" name="anchor"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">URL для ссылки</label>
                            <input type="url" name="anchor_url"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">URL конкурентов (контекст)</label>
                        <textarea name="competitors" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                </div>

                <button type="submit"
                    class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    🚀 Создать проект
                </button>
            </form>
        </div>

        <!-- Список проектов -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">📋 Проекты</h2>

            @if($projects->isEmpty())
                <p class="text-gray-500">Нет проектов. Создайте первый!</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Название</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Тип</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ключевое слово</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($projects as $project)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $project->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $project->type }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $project->main_keyword }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ match($project->status) {
                                                'created' => 'bg-gray-100 text-gray-800',
                                                'scraped' => 'bg-yellow-100 text-yellow-800',
                                                'structure_generated' => 'bg-blue-100 text-blue-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            } }}">
                                            {{ $project->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $project->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('seo-tool.show', $project) }}"
                                            class="text-blue-600 hover:text-blue-900 mr-3">Открыть</a>
                                        <form method="POST" action="{{ route('seo-tool.destroy', $project) }}"
                                            class="inline" onsubmit="return confirm('Удалить проект?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function seoTool() {
            return {
                projectType: 'article',
            }
        }
    </script>
</body>
</html>
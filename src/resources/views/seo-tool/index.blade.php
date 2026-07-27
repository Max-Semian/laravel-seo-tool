@extends('layouts.app')

@section('title', 'SEO Tool — Управление проектами')

@section('content')
<div class="px-4 py-8" x-data="seoTool()">
    <h1 class="text-3xl font-bold text-gray-100 mb-8">🔧 SEO Content Tool</h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-900/50 border border-green-700 text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Форма создания проекта -->
    <div class="bg-gray-800/50 rounded-lg p-6 mb-8 border border-gray-700/50">
        <h2 class="text-xl font-semibold text-gray-100 mb-4">Создать новый проект</h2>

        <form method="POST" action="{{ route('seo-tool.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Тип проекта</label>
                <div class="flex gap-4">
                    @foreach(['article' => '📝 Статья', 'rewrite' => '✏️ Рерайт', 'linkbuilding' => '🔗 Линкбилдинг'] as $val => $label)
                        <label class="inline-flex items-center">
                            <input type="radio" name="type" value="{{ $val }}"
                                x-model="projectType"
                                class="form-radio h-4 w-4 text-amber-500"
                                {{ $loop->first ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Название проекта</label>
                    <input type="text" name="name" required
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Главное ключевое слово</label>
                    <input type="text" name="main_keyword"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Гео</label>
                    <select name="geo"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="global">global</option>
                        <option value="ru">Россия</option>
                        <option value="kz">Казахстан</option>
                        <option value="by">Беларусь</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Язык</label>
                    <select name="language"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="ru">Русский</option>
                        <option value="en">English</option>
                    </select>
                </div>
            </div>

            <!-- ARTICLE FIELDS -->
            <div x-show="projectType === 'article'" x-cloak>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-4 bg-gray-900/50 rounded">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Целевое кол-во символов</label>
                        <input type="number" name="target_chars" value="5000"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Кол-во блоков</label>
                        <input type="number" name="target_blocks" value="10"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Символов на блок</label>
                        <input type="number" name="chars_per_block" value="3000"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div class="flex items-end gap-4">
                        @foreach(['inc_tables' => 'Таблицы', 'inc_lists' => 'Списки', 'inc_ol' => 'Нумер.', 'inc_faq' => 'FAQ'] as $val => $label)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="{{ $val }}"
                                    class="form-checkbox h-4 w-4 text-amber-500 rounded bg-gray-700 border-gray-600">
                                <span class="ml-2 text-sm text-gray-300">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Ключевые слова (по одному на строку)</label>
                        <textarea name="keywords_list" rows="4"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">URL конкурентов</label>
                        <textarea name="competitors" rows="4"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300">Промпт (общий)</label>
                    <textarea name="prompt_general" rows="2"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                </div>

                <div class="mb-4" x-data="{ kws: [{ key: '', density: '' }] }">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ключевые слова с плотностью (%)</label>
                    <template x-for="(kw, i) in kws" :key="i">
                        <div class="flex gap-2 mb-2">
                            <input type="text" :name="'kw_key[' + i + ']'" x-model="kw.key" placeholder="Ключевое слово"
                                class="flex-1 rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            <input type="number" :name="'kw_density[' + i + ']'" x-model="kw.density" placeholder="%"
                                class="w-24 rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            <button type="button" @click="kws.splice(i, 1)" class="text-red-400 hover:text-red-300">✕</button>
                        </div>
                    </template>
                    <button type="button" @click="kws.push({ key: '', density: '' })"
                        class="text-sm text-amber-400 hover:text-amber-300">+ Добавить ключевое слово</button>
                </div>
            </div>

            <!-- REWRITE FIELDS -->
            <div x-show="projectType === 'rewrite'" x-cloak>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300">URL существующей статьи</label>
                    <input type="url" name="existing_url"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300">Существующий контент</label>
                    <textarea name="existing_content" rows="10"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                </div>
            </div>

            <!-- LINKBUILDING FIELDS -->
            <div x-show="projectType === 'linkbuilding'" x-cloak>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Анкор</label>
                        <input type="text" name="anchor"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">URL для ссылки</label>
                        <input type="url" name="anchor_url"
                            class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300">URL конкурентов (контекст)</label>
                    <textarea name="competitors" rows="4"
                        class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-gray-100 shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                </div>
            </div>

            <button type="submit"
                class="px-6 py-3 bg-amber-600 hover:bg-amber-500 text-white font-semibold rounded-lg transition">
                🚀 Создать проект
            </button>
        </form>
    </div>

    <!-- Список проектов -->
    <div class="bg-gray-800/50 rounded-lg p-6 border border-gray-700/50">
        <h2 class="text-xl font-semibold text-gray-100 mb-4">📋 Проекты</h2>

        @if($projects->isEmpty())
            <p class="text-gray-400">Нет проектов. Создайте первый!</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-900/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Название</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Тип</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Ключевое слово</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Статус</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Дата</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($projects as $project)
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-4 py-3 text-sm font-medium text-gray-100">{{ $project->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-400">{{ $project->type }}</td>
                                <td class="px-4 py-3 text-sm text-gray-400">{{ $project->main_keyword }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        {{ match($project->status) {
                                            'created' => 'bg-gray-600 text-gray-200',
                                            'scraped' => 'bg-yellow-900/50 text-yellow-300',
                                            'structure_generated' => 'bg-blue-900/50 text-blue-300',
                                            'completed' => 'bg-green-900/50 text-green-300',
                                            default => 'bg-gray-600 text-gray-200',
                                        } }}">
                                        {{ $project->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-400">{{ $project->created_at->format('d.m.Y H:i') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <a href="{{ route('seo-tool.show', $project) }}"
                                        class="text-amber-400 hover:text-amber-300 mr-3">Открыть</a>
                                    <form method="POST" action="{{ route('seo-tool.destroy', $project) }}"
                                        class="inline" onsubmit="return confirm('Удалить проект?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300">Удалить</button>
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
@endsection

@push('scripts')
<script>
    function seoTool() {
        return { projectType: 'article' };
    }
</script>
@endpush
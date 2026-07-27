<?php

namespace App\Http\Controllers;

use App\Models\SeoProject;
use App\Models\SeoSavedPrompt;
use App\Services\SeoProjectService;
use Illuminate\Http\Request;

class SeoProjectController extends Controller
{
    protected SeoProjectService $service;

    public function __construct(SeoProjectService $service)
    {
        $this->service = $service;
    }

    /**
     * Главная страница — список проектов + форма создания
     */
    public function index()
    {
        $projects = SeoProject::latest()->get();
        $prompts = SeoSavedPrompt::where('section_type', 'general')->get();
        return view('seo-tool.index', compact('projects', 'prompts'));
    }

    /**
     * Просмотр/редактирование проекта
     */
    public function show(SeoProject $project)
    {
        return view('seo-tool.workspace', compact('project'));
    }

    /**
     * Создать проект
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:article,rewrite,linkbuilding',
            'name' => 'required|string|max:255',
            'main_keyword' => 'nullable|string|max:500',
            'geo' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:10',
            'keywords_list' => 'nullable|string',
            'competitors' => 'nullable|string',
            'target_chars' => 'nullable|integer|min:100',
            'target_blocks' => 'nullable|integer|min:1',
            'inc_tables' => 'nullable|boolean',
            'inc_lists' => 'nullable|boolean',
            'inc_ol' => 'nullable|boolean',
            'inc_faq' => 'nullable|boolean',
            'chars_per_block' => 'nullable|integer|min:100',
            'prompt_general' => 'nullable|string',
            'existing_url' => 'nullable|string|max:1000',
            'existing_content' => 'nullable|string',
            'anchor' => 'nullable|string|max:500',
            'anchor_url' => 'nullable|string|max:1000',
            'kw_key' => 'nullable|array',
            'kw_density' => 'nullable|array',
        ]);

        $params = [
            'chars' => (int)($validated['target_chars'] ?? 5000),
            'blocks' => (int)($validated['target_blocks'] ?? 10),
            'include_tables' => !empty($validated['inc_tables']),
            'include_lists' => !empty($validated['inc_lists']),
            'include_ol' => !empty($validated['inc_ol']),
            'include_faq' => !empty($validated['inc_faq']),
            'prompt_general' => $validated['prompt_general'] ?? '',
            'chars_per_block' => (int)($validated['chars_per_block'] ?? 3000),
        ];

        // Key words with density
        $totalWords = max(1, (int)round(($params['chars']) / 6.5));
        $specificKw = [];
        if (!empty($validated['kw_key'])) {
            foreach ($validated['kw_key'] as $i => $k) {
                $k = trim((string) $k);
                if ($k === '') continue;
                $density = (float)($validated['kw_density'][$i] ?? 0);
                $phraseWords = max(1, count(preg_split('/\s+/', $k)));
                $count = (int)round($density / 100 * $totalWords / $phraseWords);
                $specificKw[] = [
                    'key' => $k,
                    'density' => $density,
                    'count' => max(1, $count),
                ];
            }
        }
        $params['specific_keywords'] = $specificKw;

        // Keywords list
        $keywordsRaw = array_filter(array_map('trim', explode("\n", $validated['keywords_list'] ?? '')));
        $competitorsRaw = array_filter(array_map('trim', explode("\n", $validated['competitors'] ?? '')));

        $data = [
            'type' => $validated['type'],
            'name' => $validated['name'],
            'main_keyword' => $validated['main_keyword'] ?? '',
            'geo' => $validated['geo'] ?? 'global',
            'language' => $validated['language'] ?? 'ru',
            'keywords_json' => array_values($keywordsRaw),
            'competitors_json' => $competitorsRaw,
            'article_params' => $params,
            'existing_url' => $validated['existing_url'] ?? '',
            'existing_content' => $validated['existing_content'] ?? '',
            'anchor' => $validated['anchor'] ?? '',
            'anchor_url' => $validated['anchor_url'] ?? '',
        ];

        $project = $this->service->createProject($data);

        return redirect()->route('seo-tool.show', $project)
            ->with('success', 'Проект создан!');
    }

    /**
     * Удалить проект
     */
    public function destroy(SeoProject $project)
    {
        $project->delete();
        return redirect()->route('seo-tool.index')
            ->with('success', 'Проект удалён.');
    }
}
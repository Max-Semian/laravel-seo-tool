<?php

namespace App\Http\Controllers;

use App\Models\SeoProject;
use App\Services\SeoProjectService;
use Illuminate\Http\Request;

class SeoProjectAjaxController extends Controller
{
    protected SeoProjectService $service;

    public function __construct(SeoProjectService $service)
    {
        $this->service = $service;
    }

    /**
     * Шаг 1: Скраппинг конкурентов
     */
    public function scrape(Request $request, SeoProject $project)
    {
        $urls = $project->competitors_json ?? [];
        if (empty($urls)) {
            return response()->json(['error' => 'Нет URL конкурентов'], 422);
        }

        $result = $this->service->scrapeCompetitors($project, $urls);
        return response()->json($result);
    }

    /**
     * Шаг 2: Генерация структуры
     */
    public function generateStructure(Request $request, SeoProject $project)
    {
        $result = $this->service->generateStructure($project);
        return response()->json([
            'structure' => $result,
            'status' => $project->fresh()->status,
        ]);
    }

    /**
     * Шаг 3: Генерация контента
     */
    public function generateContent(Request $request, SeoProject $project)
    {
        $result = $this->service->generateContent($project);
        return response()->json([
            'blocks' => $result['blocks'],
            'html' => $result['html'],
            'status' => $project->fresh()->status,
        ]);
    }

    /**
     * Генерация Linkbuilding
     */
    public function generateLinkbuilding(Request $request, SeoProject $project)
    {
        if ($project->type !== 'linkbuilding') {
            return response()->json(['error' => 'Неверный тип проекта'], 422);
        }

        $content = $this->service->generateLinkbuilding($project);
        return response()->json([
            'html' => $content,
            'status' => $project->fresh()->status,
        ]);
    }

    /**
     * Rewrite контента
     */
    public function generateRewrite(Request $request, SeoProject $project)
    {
        if ($project->type !== 'rewrite') {
            return response()->json(['error' => 'Неверный тип проекта'], 422);
        }

        $content = $this->service->generateRewrite($project);
        return response()->json([
            'html' => $content,
            'status' => $project->fresh()->status,
        ]);
    }

    /**
     * Получить статус проекта
     */
    public function status(SeoProject $project)
    {
        return response()->json([
            'id' => $project->id,
            'status' => $project->status,
            'html_content' => $project->html_content,
            'structure_json' => $project->structure_json,
        ]);
    }
}
<?php

namespace App\Services;

use App\Models\SeoProject;
use Illuminate\Support\Facades\Log;

class SeoProjectService
{
    protected GeminiAI $ai;
    protected string $lang;

    public function __construct(GeminiAI $ai)
    {
        $this->ai = $ai;
        $this->lang = 'ru';
    }

    public function createProject(array $data): SeoProject
    {
        return SeoProject::create($data);
    }

    /**
     * Шаг 1: Парсинг конкурентов
     */
    public function scrapeCompetitors(SeoProject $project, array $urls): array
    {
        $results = [];
        $failed = [];

        foreach ($urls as $url) {
            $parsed = Scraper::parseUrl($url);
            if ($parsed) {
                $results[] = $parsed;
            } else {
                $failed[] = ['url' => $url, 'reason' => 'Не удалось загрузить страницу'];
            }
        }

        $project->update([
            'competitors_json' => $urls,
            'scraped_data' => $results,
            'status' => 'scraped',
        ]);

        return ['scraped' => $results, 'failed' => $failed];
    }

    /**
     * Шаг 2: Генерация структуры через AI
     */
    public function generateStructure(SeoProject $project): array
    {
        $scraped = $project->scraped_data ?? [];
        $params = $project->article_params ?? [];
        $kw = $project->keywords_json ?? [];
        $mainKw = $project->main_keyword ?? '';

        $competitorContext = '';
        foreach ($scraped as $i => $s) {
            $competitorContext .= "Конкурент " . ($i + 1) . ": {$s['url']}\n";
            $competitorContext .= "Заголовок: {$s['meta']['title']}\n";
            $competitorContext .= "H1: {$s['meta']['h1']}\n";
            $competitorContext .= "Структура: " . json_encode($s['structure'], JSON_UNESCAPED_UNICODE) . "\n\n";
        }

        $targetBlocks = $params['blocks'] ?? 10;
        $targetChars = $params['chars'] ?? 5000;

        $prompt = "Ты SEO-эксперт. Составь структуру статьи.\n\n";
        $prompt .= "Главное ключевое слово: {$mainKw}\n";
        $prompt .= "Дополнительные ключевые слова: " . implode(', ', array_column($kw, 'key')) . "\n";
        $prompt .= "Язык: {$this->lang}\n";
        $prompt .= "Целевое количество блоков (разделов): {$targetBlocks}\n";
        $prompt .= "Целевое количество символов: {$targetChars}\n\n";

        if ($competitorContext) {
            $prompt .= "Проанализируй структуру конкурентов:\n{$competitorContext}\n";
        }

        $prompt .= "Верни JSON-массив объектов: [{\"heading\": \"...\", \"type\": \"text|table|list|ol|faq\", \"chars\": число, \"prompt_ai\": \"описание\"}]";

        $result = $this->ai->generateJSON($prompt);

        $project->update([
            'structure_json' => $result,
            'status' => 'structure_generated',
        ]);

        return $result;
    }

    /**
     * Шаг 3: Генерация контента для каждого блока
     */
    public function generateContent(SeoProject $project, ?callable $progressCallback = null): array
    {
        $structure = $project->structure_json ?? [];
        $scraped = $project->scraped_data ?? [];
        $mainKw = $project->main_keyword ?? '';

        $competitorPreview = '';
        foreach ($scraped as $s) {
            $competitorPreview .= "{$s['url']}:\n{$s['full_text_preview']}\n---\n";
        }

        $blocks = [];
        foreach ($structure as $i => $section) {
            $heading = $section['heading'] ?? "Раздел " . ($i + 1);
            $type = $section['type'] ?? 'text';
            $targetChars = $section['chars'] ?? 1000;

            $prompt = "Напиши SEO-оптимизированный контент для раздела \"{$heading}\".\n";
            $prompt .= "Главное ключевое слово: {$mainKw}\n";
            $prompt .= "Тип контента: {$type}\n";
            $prompt .= "Целевая длина: {$targetChars} символов.\n";
            $prompt .= "Язык: {$this->lang}\n";
            $prompt .= "Стиль: информативный, экспертный, с естественным вхождением ключевых слов.\n";

            if ($type === 'table') {
                $prompt .= "Верни HTML-таблицу.\n";
            } elseif ($type === 'list' || $type === 'ol') {
                $prompt .= "Верни HTML-список.\n";
            } elseif ($type === 'faq') {
                $prompt .= "Верни JSON для FAQ: [{\"q\":\"...\",\"a\":\"...\"}]\n";
            }

            if ($competitorPreview) {
                $prompt .= "\nКонтекст конкурентов для анализа:\n" . mb_substr($competitorPreview, 0, 3000) . "\n";
            }

            $content = $this->ai->generate($prompt, in_array($type, ['faq', 'table']));

            $blocks[] = [
                'heading' => $heading,
                'type' => $type,
                'content' => $content,
                'chars' => mb_strlen($content),
            ];

            if ($progressCallback) {
                $progressCallback($i + 1, count($structure));
            }
        }

        // Собираем финальный HTML
        $html = $this->buildHtml($blocks);

        $project->update([
            'content_json' => $blocks,
            'html_content' => $html,
            'status' => 'completed',
        ]);

        return ['blocks' => $blocks, 'html' => $html];
    }

    /**
     * Сборка HTML из блоков
     */
    public function buildHtml(array $blocks): string
    {
        $html = '<article>';

        foreach ($blocks as $block) {
            $heading = e($block['heading'] ?? '');
            $content = $block['content'] ?? '';
            $type = $block['type'] ?? 'text';

            // Если контент уже HTML (таблица, список, FAQ) — не оборачиваем в <p>
            $isHtml = in_array($type, ['table', 'list', 'ol']);

            $html .= "<h2>{$heading}</h2>\n";

            if ($type === 'faq') {
                $faqData = json_decode($content, true);
                if (is_array($faqData)) {
                    $html .= '<div class="faq">' . "\n";
                    foreach ($faqData as $item) {
                        $q = e($item['q'] ?? '');
                        $a = $item['a'] ?? '';
                        $html .= "<div class=\"faq-item\"><h3>{$q}</h3><div class=\"faq-answer\">{$a}</div></div>\n";
                    }
                    $html .= '</div>' . "\n";
                } else {
                    $html .= "<div>{$content}</div>\n";
                }
            } elseif ($isHtml) {
                $html .= $content . "\n";
            } else {
                $html .= "<p>{$content}</p>\n";
            }
        }

        $html .= '</article>';
        return $html;
    }

    /**
     * Генерация контента для Linkbuilding
     */
    public function generateLinkbuilding(SeoProject $project): string
    {
        $kw = $project->main_keyword ?? '';
        $anchor = $project->anchor ?? '';
        $anchorUrl = $project->anchor_url ?? '';
        $geo = $project->geo ?? 'global';

        $prompt = "Ты SEO-специалист по крауд-маркетингу и линкбилдингу.\n";
        $prompt .= "Создай экспертный комментарий/статью для размещения на внешнем ресурсе.\n";
        $prompt .= "Ключевое слово: {$kw}\n";
        $prompt .= "Анкор: {$anchor}\n";
        $prompt .= "URL для ссылки: {$anchorUrl}\n";
        $prompt .= "Гео: {$geo}\n";
        $prompt .= "Язык: {$this->lang}\n";
        $prompt .= "Требования: естественное вхождение ссылки, экспертность, польза для читателя, 1000-2000 символов.\n";
        $prompt .= "Верни финальный HTML-контент, готовый к публикации.";

        $content = $this->ai->generate($prompt);

        $project->update([
            'html_content' => $content,
            'linkbuild_data' => $content,
            'status' => 'completed',
        ]);

        return $content;
    }

    /**
     * Rewrite существующего контента
     */
    public function generateRewrite(SeoProject $project): string
    {
        $kw = $project->main_keyword ?? '';
        $existing = $project->existing_content ?? '';
        $url = $project->existing_url ?? '';

        $prompt = "Ты SEO-копирайтер. Перепиши статью с улучшением SEO-показателей.\n";
        $prompt .= "Главное ключевое слово: {$kw}\n";
        if ($url) $prompt .= "Исходный URL: {$url}\n";
        $prompt .= "Язык: {$this->lang}\n";
        $prompt .= "Требования: сохрани смысл, улучши структуру (H2, H3), добавь списки/таблицы, естественные вхождения ключевых слов, уникальность >90%.\n";
        $prompt .= "Исходный текст:\n{$existing}\n\n";
        $prompt .= "Верни финальный HTML.";

        $content = $this->ai->generate($prompt);

        $project->update([
            'html_content' => $content,
            'status' => 'completed',
        ]);

        return $content;
    }
}
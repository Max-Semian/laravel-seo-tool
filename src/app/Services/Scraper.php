<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Scraper
{
    public static function parseUrl(string $url): ?array
    {
        $html = self::fetch($url);
        if (!$html) return null;

        $clean = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
        $clean = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $clean);
        $clean = preg_replace('/<nav\b[^>]*>.*?<\/nav>/is', '', $clean);
        $clean = preg_replace('/<footer\b[^>]*>.*?<\/footer>/is', '', $clean);
        $clean = preg_replace('/<header\b[^>]*>.*?<\/header>/is', '', $clean);
        $clean = preg_replace('/<!--.*?-->/s', '', $clean);

        $meta = ['title' => '', 'description' => '', 'h1' => ''];
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $clean, $m))
            $meta['title'] = trim(strip_tags($m[1]));
        if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\'](.*?)["\']/is', $clean, $m))
            $meta['description'] = trim($m[1]);
        if (preg_match('/<h1[^>]*>(.*?)<\/h1>/is', $clean, $m))
            $meta['h1'] = trim(strip_tags($m[1]));

        $structure = self::buildStructure($clean);
        $fullText = preg_replace('/\s+/', ' ', strip_tags($clean));
        $fullText = trim($fullText);

        return [
            'url' => $url,
            'meta' => $meta,
            'structure' => $structure,
            'full_text_preview' => mb_substr($fullText, 0, 8000),
            'total_chars' => mb_strlen($fullText),
        ];
    }

    public static function fetch(string $url): ?string
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; SEOAnalyzer/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])->get($url);
            if ($response->successful()) return $response->body();
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }

    private static function buildStructure(string $html): array
    {
        $structure = [];
        $currentH2 = '';
        preg_match_all('/<h([2-6])[^>]*>(.*?)<\/h\1>/is', $html, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $level = (int) $m[1];
            $text = trim(strip_tags($m[2]));
            if ($text === '') continue;
            if ($level === 2) {
                $currentH2 = $text;
                $structure[] = ['level' => 2, 'text' => $text];
            } elseif ($level === 3 && $currentH2) {
                $structure[] = ['level' => 3, 'text' => $text, 'parent' => $currentH2];
            }
        }
        return $structure;
    }
}
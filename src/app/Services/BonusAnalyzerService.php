<?php

namespace App\Services;

use App\Models\Bonus;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BonusAnalyzerService
{
    protected GeminiAI $ai;
    protected string $scraperApiKey;

    public function __construct(GeminiAI $ai)
    {
        $this->ai = $ai;
        $this->scraperApiKey = config('services.scraperapi.api_key') ?? '';
    }

    // ─── PUBLIC API ────────────────────────────────────────

    public function parseFromUrl(string $url): ?array
    {
        $html = $this->fetchContentSmart($url);
        if (str_starts_with($html, 'BLOCKED_ALL') || empty($html)) {
            return null;
        }

        $cleanText = $this->getCleanText($html);
        if (mb_strlen($cleanText) < 100) return null;

        return $this->analyzeWithAI($cleanText, $url);
    }

    public function parseFromText(string $text): array
    {
        return $this->analyzeWithAI($text, '');
    }

    // ─── FETCH STRATEGY (как в оригинале) ─────────────────

    protected function fetchContentSmart(string $url): string
    {
        $direct = $this->fetchDirect($url);

        // Known SPA platforms
        $platformText = $this->fetchKnownPlatformContent($url, $direct['html'] ?? '');
        if ($platformText !== null) return $platformText;

        if ($direct['http_code'] >= 200 && $direct['http_code'] < 400 && $this->isUsableFetchedContent($direct['html'] ?? '')) {
            return $direct['html'] ?? '';
        }

        $needsRender = ($direct['http_code'] >= 200 && $direct['http_code'] < 400 && $this->isSpaSkeleton($direct['html'] ?? ''))
            || $direct['http_code'] === 0 || $direct['http_code'] >= 400;

        // ScraperAPI with render
        if ($needsRender && !empty($this->scraperApiKey)) {
            $r = $this->scraperApiFetch($url, true, 12000, true, 90);
            if ($r['http_code'] === 200 && $this->isUsableFetchedContent($r['body']))
                return $r['body'];

            $r = $this->scraperApiFetch($url, true, 12000, false, 80);
            if ($r['http_code'] === 200 && $this->isUsableFetchedContent($r['body']))
                return $r['body'];
        }

        // ScraperAPI static
        if (!empty($this->scraperApiKey)) {
            $r = $this->scraperApiFetch($url, false, 0, true, 60);
            if ($r['http_code'] === 200 && $this->isUsableFetchedContent($r['body']))
                return $r['body'];
        }

        return 'BLOCKED_ALL';
    }

    protected function fetchDirect(string $url): array
    {
        try {
            $response = Http::timeout(35)
                ->withOptions(['verify' => false])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])->get($url);

            return [
                'html' => $response->body(),
                'http_code' => $response->status(),
            ];
        } catch (\Exception $e) {
            return ['html' => '', 'http_code' => 0];
        }
    }

    protected function scraperApiFetch(string $url, bool $render, int $renderDelay, bool $premium, int $timeout): array
    {
        if (empty($this->scraperApiKey)) return ['body' => '', 'http_code' => 0];

        try {
            $params = [
                'api_key' => $this->scraperApiKey,
                'url' => $url,
                'render' => $render ? 'true' : 'false',
                'premium' => $premium ? 'true' : 'false',
            ];
            if ($render && $renderDelay > 0) $params['render_delay'] = $renderDelay;

            $response = Http::timeout($timeout)
                ->withOptions(['verify' => false])
                ->get('https://api.scraperapi.com/?' . http_build_query($params));

            return ['body' => $response->body(), 'http_code' => $response->status()];
        } catch (\Exception $e) {
            return ['body' => '', 'http_code' => 0];
        }
    }

    // ─── CONTENT QUALITY CHECKS ────────────────────────────

    protected function isBlockedContent(string $html): bool
    {
        $markers = [
            'access denied', 'not available in your country', 'checking your browser',
            'just a moment', 'error 1020', 'cf-browser-verification',
            'captcha', 'forbidden', 'request blocked',
        ];
        $lower = mb_strtolower(strip_tags($html), 'UTF-8');
        foreach ($markers as $m) {
            if (str_contains($lower, $m)) return true;
        }
        return false;
    }

    protected function isSpaSkeleton(string $html): bool
    {
        $textLen = mb_strlen($this->getCleanText($html), 'UTF-8');
        $htmlLen = strlen($html);
        $ratio = $htmlLen > 0 ? $textLen / $htmlLen : 0;
        return $textLen < 1500 || ($htmlLen > 15000 && $ratio < 0.015);
    }

    protected function isUsableFetchedContent(string $html): bool
    {
        if (empty($html) || $this->isBlockedContent($html)) return false;
        if ($this->isSpaSkeleton($html)) return false;
        return true;
    }

    // ─── PLATFORM-SPECIFIC FETCHERS ────────────────────────

    protected function fetchKnownPlatformContent(string $url, string $directHtml = ''): ?string
    {
        // TrainCDN / Betro
        if (preg_match('~/bonus/(?:rules|casino/promotions)/~i', $url) || $this->isTrainCDNPlatform($directHtml)) {
            $text = $this->fetchTrainCDNBonus($url);
            if ($text !== null) return $text;
        }
        return null;
    }

    protected function isTrainCDNPlatform(string $html): bool
    {
        foreach (['__V3_HOST_APP__', 'v3.traincdn.com', '/bonus-api/page/bonus', 'sys-promotions-and-bonuses-front'] as $m) {
            if (stripos($html, $m) !== false) return true;
        }
        return false;
    }

    protected function fetchTrainCDNBonus(string $pageUrl): ?string
    {
        $parsed = parse_url($pageUrl);
        if (!$parsed || empty($parsed['host'])) return null;
        $base = $parsed['scheme'] . '://' . $parsed['host'];

        if (!preg_match('~/bonus/(?:rules|casino/promotions)/([^/?#]+)~i', $pageUrl, $m)) return null;
        $slug = $m[1];

        $candidates = [
            "$base/web-api/api/v3/bonuses/" . rawurlencode($slug) . '?mf=1',
            "$base/bonus-api/page/bonus/" . rawurlencode($slug) . '?language=en&country=de&currency=EUR',
        ];

        foreach ($candidates as $apiUrl) {
            try {
                $res = Http::timeout(35)->withOptions(['verify' => false])
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get($apiUrl);
                if ($res->successful()) {
                    $payload = $res->json();
                    $text = $this->extractTrainCDNText($payload, $parsed['host']);
                    if ($text !== null) return $text;
                }
            } catch (\Exception $e) {}
        }
        return null;
    }

    protected function extractTrainCDNText(array $payload, string $host): ?string
    {
        $root = $payload['data'] ?? ($payload['bonus'] ?? $payload);
        if (!is_array($root)) return null;

        $brandHint = ucwords(str_replace(['-', '_'], ' ', strtok($host, '.')));
        $texts = [];
        $texts[] = "Casino: $host (Brand: $brandHint)";

        foreach (['name', 'title', 'previewTitle', 'previewText', 'seoTitle'] as $f) {
            if (!empty($root[$f]) && is_string($root[$f]))
                $texts[] = "Bonus: " . $root[$f];
        }

        $this->collectTextsRecursive($root, $texts);
        $result = implode("\n\n", array_filter($texts));
        return mb_strlen($result) > 200 ? $result : null;
    }

    protected function collectTextsRecursive($node, array &$texts): void
    {
        if (is_string($node) && strlen($node) > 30 && !preg_match('~^(https?:)?//|\.(png|jpe?g|webp|css|js)~i', $node)) {
            $texts[] = strip_tags($node);
            return;
        }
        if (is_array($node)) {
            foreach ($node as $v) $this->collectTextsRecursive($v, $texts);
        }
    }

    // ─── TEXT CLEANING ─────────────────────────────────────

    public function getCleanText(string $html): string
    {
        if (empty($html)) return '';
        $html = preg_replace('@<script[^>]*?>.*?</script>@si', '', $html);
        $html = preg_replace('@<style[^>]*?>.*?</style>@si', '', $html);

        $blocks = ['<br>', '<br/>', '<br />', '</div>', '</p>', '</li>',
            '</h1>', '</h2>', '</h3>', '</h4>', '</h5>', '</h6>',
            '</section>', '</td>', '</tr>', '</nav>', '</header>', '</footer>'];
        $html = str_replace($blocks, ' ', $html);

        $text = strip_tags($html);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim(html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
    }

    // ─── AI ANALYSIS ───────────────────────────────────────

    public function analyzeWithAI(string $text, string $url = ''): array
    {
        $allowedTypes = 'welcome,no_deposit,free_spins,cashback,reload,wager,sports,high_roller,exclusive,seasonal,loyalty';
        $contentHash = hash('sha256', $text);
        $textSample = mb_substr($text, 0, 60000, 'UTF-8');

        $prompt = "Act as a Senior Compliance Officer. Audit the provided text to extract bonus terms.\n\n"
            . "CRITICAL: Read deep into the text. Look for 'Welcome Package' or 'First Deposit Bonus' rules.\n\n"
            . "Extract JSON:\n"
            . '{"brand_name":"", "bonus_type":"one of: '.$allowedTypes.'", '
            . '"bonus_amount":"", "wager_value":0, "min_deposit":"", '
            . '"max_cashout":"", "promo_code":"", '
            . '"ai_status":"fair|toxic|warning", '
            . '"main_category":"welcome|cashback|freespins|reload|sports", '
            . '"verdict":"Краткий вердикт на русском", '
            . '"description":"Описание на русском (2-3 предложения)", '
            . '"terms_issues":["скрытые условия"], '
            . '"safety_score":1-10}' . "\n\n"
            . "Text:\n{$textSample}";

        $result = $this->ai->generateJSON($prompt);
        $result['verdict'] = $result['verdict'] ?? 'Не удалось проанализировать';
        $result['ai_status'] = in_array($result['ai_status'] ?? '', ['fair', 'toxic', 'warning'], true) ? $result['ai_status'] : 'warning';
        $result['bonus_type'] = $result['bonus_type'] ?? 'unknown';
        $result['safety_score'] = $result['safety_score'] ?? 5;
        $result['_content_hash'] = $contentHash;
        $result['_source_url'] = $url;

        return $result;
    }

    // ─── SAVE TO DB ────────────────────────────────────────

    public function saveBonus(array $data, string $langCode = 'ru'): Bonus
    {
        $slug = Str::slug(($data['brand_name'] ?? 'unknown') . '-' . ($data['bonus_type'] ?? 'bonus') . '-' . Str::random(6));

        $wager = $data['wager_value'] ?? '';
        $bonus = Bonus::create([
            'slug' => $slug,
            'brand_name' => $data['brand_name'] ?? 'Unknown',
            'bonus_type' => $data['bonus_type'] ?? 'unknown',
            'main_category' => $data['main_category'] ?? 'unknown',
            'bonus_amount' => $data['bonus_amount'] ?? '',
            'wager_value' => is_numeric($wager) ? (int)$wager : $wager,
            'min_deposit' => $data['min_deposit'] ?? '',
            'max_cashout' => $data['max_cashout'] ?? '',
            'promo_code' => $data['promo_code'] ?? '',
            'ai_status' => $data['ai_status'] ?? 'pending',
            'moderation_status' => 'pending',
            'scraped_from_url' => $data['_source_url'] ?? '',
            'raw_ai_data' => json_encode($data, JSON_UNESCAPED_UNICODE),
        ]);

        $bonus->translations()->create([
            'lang_code' => $langCode,
            'bonus_name' => $data['bonus_name'] ?? $data['brand_name'] ?? 'Bonus',
            'verdict' => $data['verdict'] ?? '',
            'description' => $data['description'] ?? '',
            'terms_text' => json_encode($data['terms_issues'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);

        Brand::firstOrCreate(
            ['name' => $bonus->brand_name],
            ['slug' => Str::slug($bonus->brand_name), 'ai_description' => $data['description'] ?? '']
        );

        return $bonus->fresh();
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAI
{
    private string $key;
    private string $model;
    private float $temperature;

    public function __construct()
    {
        $this->key = config("services.gemini.api_key");
        $this->model = config("services.gemini.model", "gemini-2.5-flash");
        $this->temperature = 0.7;
    }

    public function generate(string $prompt, bool $jsonMode = false, ?float $tempOverride = null): string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->key}";
        $temp = $tempOverride ?? $this->temperature;

        $data = [
            "contents" => [["parts" => [["text" => $prompt]]]],
            "generationConfig" => [
                "temperature" => $temp,
                "maxOutputTokens" => 65535,
            ],
        ];

        if ($jsonMode) {
            $data["generationConfig"]["responseMimeType"] = "application/json";
        }

        try {
            $response = Http::timeout(120)->withHeaders([
                "Content-Type" => "application/json",
            ])->post($url, $data);

            if (!$response->successful()) {
                return "AI_ERROR: " . $response->body();
            }

            $json = $response->json();
            $text = $json["candidates"][0]["content"]["parts"][0]["text"] ?? null;

            if (!$text) {
                $errMsg = $json["error"]["message"] ?? "Unknown AI error";
                return "AI_ERROR: $errMsg";
            }

            return $text;
        } catch (\Exception $e) {
            Log::error("GeminiAI error: " . $e->getMessage());
            return "AI_ERROR: " . $e->getMessage();
        }
    }

    public function generateJSON(string $prompt, ?float $temp = null): array
    {
        $raw = $this->generate($prompt, true, $temp);
        $raw = preg_replace("/^```json\s*/i", "", trim($raw));
        $raw = preg_replace("/^```\s*/i", "", $raw);
        $raw = preg_replace("/\s*```$/i", "", $raw);
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
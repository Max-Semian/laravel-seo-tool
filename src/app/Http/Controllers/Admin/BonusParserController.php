<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\BonusAnalyzerService;
use Illuminate\Http\Request;

class BonusParserController extends Controller
{
    protected BonusAnalyzerService $service;

    public function __construct(BonusAnalyzerService $service)
    {
        $this->service = $service;
    }

    public function parse(Request $request)
    {
        $apiKey = config("services.gemini.api_key");
        if (empty($apiKey)) {
            return response()->json(["error" => "GEMINI_API_KEY не задан. Добавьте его в src/.env и перезапустите контейнер."]);
        }

        $mode = $request->input("mode", "url");
        $url = $request->input("url", "");
        $text = $request->input("text", "");

        if ($mode === "url") {
            if (empty($url)) {
                return response()->json(["error" => "Введите URL"]);
            }
            if (!preg_match("~^https?://~i", $url)) {
                $url = "https://" . $url;
            }
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                return response()->json(["error" => "Некорректный URL"]);
            }

            $result = $this->service->parseFromUrl($url);
            if ($result === null) {
                return response()->json(["error" => "Не удалось загрузить страницу. Попробуйте вставить текст вручную."]);
            }
        } else {
            if (empty(trim($text))) {
                return response()->json(["error" => "Вставьте текст бонусных условий"]);
            }
            $result = $this->service->parseFromText($text);
        }

        // Проверяем, что AI вернул осмысленный результат
        if (empty($result["brand_name"]) || $result["brand_name"] === "Unknown") {
            return response()->json(["error" => "AI не смог проанализировать текст. Проверьте GEMINI_API_KEY или попробуйте другой текст."]);
        }

        $bonus = $this->service->saveBonus($result);

        return response()->json([
            "success" => true,
            "bonus_id" => $bonus->id,
            "slug" => $bonus->slug,
            "message" => "Бонус успешно распарсен и сохранён. Ожидает модерации.",
            "url" => route("bonuses.show", $bonus),
        ]);
    }
}

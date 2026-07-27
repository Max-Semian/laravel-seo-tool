<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Bonus;
use App\Models\Brand;

class BonusSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ["name" => "Vulkan Vegas", "slug" => "vulkan-vegas", "rating" => "4.5", "ai_description" => "Популярное казино с широким выбором слотов и бонусов."],
            ["name" => "1xBet", "slug" => "1xbet", "rating" => "4.2", "ai_description" => "Международный букмекер с большим выбором спортивных и казино бонусов."],
            ["name" => "Pin-Up", "slug" => "pin-up", "rating" => "4.0", "ai_description" => "Яркое казино с щедрой программой лояльности."],
            ["name" => "Play Fortuna", "slug" => "play-fortuna", "rating" => "4.3", "ai_description" => "Казино с быстрыми выплатами и еженедельными бонусами."],
            ["name" => "JoyCasino", "slug" => "joycasino", "rating" => "3.8", "ai_description" => "Казино с большим выбором игр и турнирами."],
        ];

        foreach ($brands as $b) {
            Brand::firstOrCreate(["name" => $b["name"]], $b);
        }

        $bonuses = [
            [
                "brand_name" => "Vulkan Vegas", "bonus_type" => "welcome", "main_category" => "welcome",
                "bonus_amount" => "100% до €1000 + 125 FS", "wager_value" => 35, "min_deposit" => "€10",
                "max_cashout" => "€5000", "ai_status" => "fair", "is_featured" => true,
                "translate" => ["bonus_name" => "Welcome Package 100%", "verdict" => "Fair — вейджер 35x, приемлемые условия.", "description" => "Отличный стартовый пакет для новых игроков."],
            ],
            [
                "brand_name" => "1xBet", "bonus_type" => "welcome", "main_category" => "welcome",
                "bonus_amount" => "100% до €1500", "wager_value" => 40, "min_deposit" => "€10",
                "max_cashout" => "€10000", "ai_status" => "fair", "is_featured" => true,
                "translate" => ["bonus_name" => "Sports Welcome Bonus", "verdict" => "Fair — стандартный вейджер 40x.", "description" => "Большой бонус на первый депозит для ставок на спорт."],
            ],
            [
                "brand_name" => "Pin-Up", "bonus_type" => "cashback", "main_category" => "cashback",
                "bonus_amount" => "10% кэшбэк еженедельно", "wager_value" => 0, "min_deposit" => "€0",
                "max_cashout" => "€1000", "ai_status" => "fair", "is_featured" => false,
                "translate" => ["bonus_name" => "Weekly Cashback 10%", "verdict" => "Fair — без вейджера, чистый кэшбэк.", "description" => "Возврат 10% проигранных средств каждую неделю."],
            ],
            [
                "brand_name" => "Play Fortuna", "bonus_type" => "free_spins", "main_category" => "freespins",
                "bonus_amount" => "50 FS без депозита", "wager_value" => 50, "min_deposit" => "€0",
                "max_cashout" => "€100", "ai_status" => "warning", "is_featured" => false,
                "translate" => ["bonus_name" => "50 Free Spins No Deposit", "verdict" => "Warning — вейджер 50x на выигрыш с фриспинов.", "description" => "50 бесплатных вращений без депозита на Book of Dead."],
            ],
            [
                "brand_name" => "JoyCasino", "bonus_type" => "welcome", "main_category" => "welcome",
                "bonus_amount" => "200% до €500", "wager_value" => 45, "min_deposit" => "€20",
                "max_cashout" => "€3000", "ai_status" => "toxic", "is_featured" => false,
                "translate" => ["bonus_name" => "200% Welcome Bonus", "verdict" => "Toxic — высокий вейджер 45x + скрытые ограничения по максимальной сумме вывода.", "description" => "Щедрый бонус, но с жёсткими условиями отыгрыша."],
            ],
            [
                "brand_name" => "1xBet", "bonus_type" => "reload", "main_category" => "reload",
                "bonus_amount" => "50% до €200 каждую пятницу", "wager_value" => 35, "min_deposit" => "€15",
                "max_cashout" => "€2000", "ai_status" => "fair", "is_featured" => false,
                "translate" => ["bonus_name" => "Friday Reload 50%", "verdict" => "Fair — пятничный бонус со стандартным вейджером.", "description" => "Пополняй счёт каждую пятницу и получай 50% бонус."],
            ],
            [
                "brand_name" => "Vulkan Vegas", "bonus_type" => "free_spins", "main_category" => "freespins",
                "bonus_amount" => "30 FS за регистрацию", "wager_value" => 40, "min_deposit" => "€0",
                "max_cashout" => "€50", "ai_status" => "toxic", "is_featured" => false,
                "translate" => ["bonus_name" => "30 Free Spins for Registration", "verdict" => "Toxic — макс. вывод выигрыша с FS всего €50, высокий вейджер.", "description" => "30 бесплатных вращений за регистрацию без депозита."],
            ],
        ];

        foreach ($bonuses as $data) {
            $slug = \Illuminate\Support\Str::slug($data["brand_name"] . "-" . $data["bonus_type"] . "-" . \Illuminate\Support\Str::random(6));

            $bonus = Bonus::create([
                "slug" => $slug,
                "brand_name" => $data["brand_name"],
                "bonus_type" => $data["bonus_type"],
                "main_category" => $data["main_category"],
                "bonus_amount" => $data["bonus_amount"],
                "wager_value" => $data["wager_value"],
                "min_deposit" => $data["min_deposit"],
                "max_cashout" => $data["max_cashout"],
                "ai_status" => $data["ai_status"],
                "is_featured" => $data["is_featured"],
                "moderation_status" => "approved",
            ]);

            $t = $data["translate"];
            $bonus->translations()->create([
                "lang_code" => "ru",
                "bonus_name" => $t["bonus_name"],
                "verdict" => $t["verdict"],
                "description" => $t["description"],
            ]);
        }

        $this->command->info("Сидер: создано " . count($brands) . " брендов и " . count($bonuses) . " бонусов.");
    }
}

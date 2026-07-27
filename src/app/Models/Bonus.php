<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $table = "bonuses_core";

    protected $fillable = [
        "slug", "brand_name", "bonus_type", "main_category",
        "bonus_amount", "wager_value", "min_deposit", "max_cashout",
        "promo_code", "ai_status", "is_featured", "moderation_status",
        "scraped_from_url",
    ];

    protected function casts(): array
    {
        return [
            "is_featured" => "boolean",
        ];
    }

    public function translations()
    {
        return $this->hasMany(BonusTranslation::class, "bonus_id");
    }

    public function translation(string $lang = "ru")
    {
        return $this->hasOne(BonusTranslation::class, "bonus_id")
            ->where("lang_code", $lang);
    }

    public function scopeApproved($q)
    {
        return $q->where("moderation_status", "approved");
    }

    public function scopeFeatured($q)
    {
        return $q->where("is_featured", true);
    }
}

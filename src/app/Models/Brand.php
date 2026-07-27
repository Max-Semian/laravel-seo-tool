<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        "slug", "name", "logo", "rating", "country",
        "min_deposit", "website_url", "ai_description",
    ];

    public function bonuses()
    {
        return $this->hasMany(Bonus::class, "brand_name", "name");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonusTranslation extends Model
{
    protected $table = "bonuses_translations";

    protected $fillable = [
        "bonus_id", "lang_code", "bonus_name", "verdict",
        "description", "terms_text",
    ];

    public function bonus()
    {
        return $this->belongsTo(Bonus::class);
    }
}

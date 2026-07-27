<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSavedPrompt extends Model
{
    protected $table = "seo_saved_prompts";

    protected $fillable = [
        "name", "prompt", "section_type",
    ];
}

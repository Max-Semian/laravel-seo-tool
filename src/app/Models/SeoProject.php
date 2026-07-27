<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoProject extends Model
{
    protected $table = "seo_projects";

    protected $fillable = [
        "type", "name", "main_keyword", "geo", "language",
        "keywords_json", "competitors_json", "scraped_data",
        "article_params", "prompts_json", "structure_json",
        "content_json", "html_content", "existing_url",
        "existing_content", "linkbuild_data", "anchor",
        "anchor_url", "status",
    ];

    protected function casts(): array
    {
        return [
            "keywords_json"     => "array",
            "competitors_json"  => "array",
            "scraped_data"      => "array",
            "article_params"    => "array",
            "prompts_json"      => "array",
            "structure_json"    => "array",
            "content_json"      => "array",
        ];
    }
}

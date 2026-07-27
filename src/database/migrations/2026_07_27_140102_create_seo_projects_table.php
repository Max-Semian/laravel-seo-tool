<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_projects', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['article', 'rewrite', 'linkbuilding']);
            $table->string('name');
            $table->string('main_keyword', 500)->nullable();
            $table->string('geo', 100)->default('global');
            $table->string('language', 10)->default('ru');
            $table->longText('keywords_json')->nullable()->comment('JSON: массив ключевых слов');
            $table->text('competitors_json')->nullable()->comment('JSON: массив URL конкурентов');
            $table->longText('scraped_data')->nullable()->comment('JSON: распарсенные страницы');
            $table->text('article_params')->nullable()->comment('JSON: chars, blocks, tables, etc.');
            $table->text('prompts_json')->nullable()->comment('JSON: сохранённые промпты');
            $table->longText('structure_json')->nullable()->comment('JSON: сгенерированная структура');
            $table->longText('content_json')->nullable()->comment('JSON: блоки контента');
            $table->longText('html_content')->nullable()->comment('Финальный HTML');
            $table->string('existing_url', 1000)->nullable();
            $table->longText('existing_content')->nullable();
            $table->longText('linkbuild_data')->nullable();
            $table->string('anchor', 500)->nullable();
            $table->string('anchor_url', 1000)->nullable();
            $table->string('status', 50)->default('created');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_projects');
    }
};
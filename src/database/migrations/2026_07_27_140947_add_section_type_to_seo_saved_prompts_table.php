<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seo_saved_prompts', function (Blueprint $table) {
            if (!Schema::hasColumn('seo_saved_prompts', 'section_type')) {
                $table->enum('section_type', ['article', 'rewrite', 'linkbuilding', 'html', 'general'])->default('general')->after('prompt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seo_saved_prompts', function (Blueprint $table) {
            if (Schema::hasColumn('seo_saved_prompts', 'section_type')) {
                $table->dropColumn('section_type');
            }
        });
    }
};
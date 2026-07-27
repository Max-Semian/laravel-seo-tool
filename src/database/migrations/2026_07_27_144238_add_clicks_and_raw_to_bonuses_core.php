<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bonuses_core', function (Blueprint $table) {
            if (!Schema::hasColumn('bonuses_core', 'clicks_count')) {
                $table->integer('clicks_count')->default(0)->after('scraped_from_url');
            }
            if (!Schema::hasColumn('bonuses_core', 'raw_ai_data')) {
                $table->longText('raw_ai_data')->nullable()->after('clicks_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bonuses_core', function (Blueprint $table) {
            $table->dropColumn(['clicks_count', 'raw_ai_data']);
        });
    }
};
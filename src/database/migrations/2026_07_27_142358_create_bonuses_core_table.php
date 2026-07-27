<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonuses_core', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('brand_name');
            $table->string('bonus_type')->nullable();
            $table->string('main_category')->nullable();
            $table->string('bonus_amount')->nullable();
            $table->string('wager_value')->nullable();
            $table->string('min_deposit')->nullable();
            $table->string('max_cashout')->nullable();
            $table->string('promo_code')->nullable();
            $table->string('ai_status')->default('pending')->comment('toxic/fair/pending');
            $table->boolean('is_featured')->default(false);
            $table->string('moderation_status')->default('pending');
            $table->string('scraped_from_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses_core');
    }
};
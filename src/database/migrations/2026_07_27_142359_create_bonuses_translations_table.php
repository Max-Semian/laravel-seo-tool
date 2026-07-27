<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonuses_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bonus_id')->constrained('bonuses_core')->cascadeOnDelete();
            $table->string('lang_code', 10)->default('ru');
            $table->string('bonus_name')->nullable();
            $table->text('verdict')->nullable();
            $table->longText('description')->nullable();
            $table->text('terms_text')->nullable();
            $table->timestamps();

            $table->unique(['bonus_id', 'lang_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses_translations');
    }
};
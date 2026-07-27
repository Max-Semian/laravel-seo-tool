<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_stats', function (Blueprint $table) {
            $table->id();
            $table->string('affiliate_id');
            $table->string('player_id')->nullable();
            $table->string('country')->nullable();
            $table->string('month', 20)->nullable()->comment('April/May/June/July/All');
            $table->decimal('deposit_sum', 16, 8)->default(0);
            $table->decimal('bet_sum', 16, 8)->default(0);
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();

            $table->index('affiliate_id');
            $table->index('month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_stats');
    }
};
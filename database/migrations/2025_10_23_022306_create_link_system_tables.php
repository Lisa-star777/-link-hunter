<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Сначала создаём donors
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->unique();
            $table->string('title')->nullable();
            $table->string('topic')->nullable();
            $table->boolean('is_indexed')->default(true);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });

        // Потом создаём links БЕЗ внешнего ключа (пока)
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donor_id'); // Временная связь
            $table->string('donor_url', 2048);
            $table->string('target_url', 2048);
            $table->string('anchor', 500);
            $table->enum('rel', ['follow','nofollow','sponsored','ugc'])->default('follow');
            $table->boolean('is_suspicious')->default(false);
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['rel', 'is_suspicious']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('links');
        Schema::dropIfExists('donors');
    }
};
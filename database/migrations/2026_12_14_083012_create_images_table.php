<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Minimal model of a fractal image (Sprint 8): only the fields needed
     * to display an image on the home page. The complete model is
     * introduced in Sprint 9.
     */
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('thumbnail_path')->nullable();
            // Temporary column: from Sprint 10, the average rating will be
            // computed from the reviews instead of being stored.
            $table->decimal('average_rating', 3, 1)->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};

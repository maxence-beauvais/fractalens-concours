<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Completes the minimal model of the images (Sprint 8) with all the
     * information given when an image is submitted (Sprint 9).
     */
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->text('description');
            $table->text('command_line');
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->string('category', 20)->index();
            $table->string('large_path');
            $table->string('thumbnail_path')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable()->change();
            $table->dropIndex(['category']);
            $table->dropColumn(['description', 'command_line', 'width', 'height', 'category', 'large_path']);
        });
    }
};

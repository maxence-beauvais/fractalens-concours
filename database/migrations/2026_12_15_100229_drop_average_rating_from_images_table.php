<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The average rating of an image is no longer stored: it is computed
     * from the reviews of the image (see the "rating" global scope of the
     * Image model), so that it is always up to date.
     */
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn('average_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->decimal('average_rating', 3, 1)->nullable()->after('large_path');
        });
    }
};

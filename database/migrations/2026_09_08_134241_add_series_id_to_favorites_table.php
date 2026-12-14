<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            // movie_id alanını opsiyonel (nullable) yapar
            $table->foreignId('movie_id')->nullable()->change();

            // series_id sütunu veritabanında yoksa ekler
            if (!Schema::hasColumn('favorites', 'series_id')) {
                $table->foreignId('series_id')->nullable()->constrained()->onDelete('cascade')->after('movie_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            if (Schema::hasColumn('favorites', 'series_id')) {
                $table->dropForeign(['series_id']);
                $table->dropColumn('series_id');
            }
            $table->foreignId('movie_id')->nullable(false)->change();
        });
    }
};
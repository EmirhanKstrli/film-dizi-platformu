<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movie_likes', function (Blueprint $table) {
            // movie_id sütununu opsiyonel yapıyoruz
            $table->foreignId('movie_id')->nullable()->change();
            
            // series_id sütununu ekliyoruz
            $table->foreignId('series_id')->nullable()->constrained('series')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('movie_likes', function (Blueprint $table) {
            $table->dropForeign(['series_id']);
            $table->dropColumn('series_id');
        });
    }
};
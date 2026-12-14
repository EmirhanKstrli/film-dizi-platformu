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
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Dizi Adı
            $table->string('original_name')->nullable(); // Orijinal Adı
            $table->string('image'); // Afiş Resim Yolu
            $table->integer('season_count')->default(1); // Sezon Sayısı
            $table->integer('episode_count')->nullable(); // Toplam Bölüm Sayısı
            $table->integer('year'); // Başlangıç Yılı
            $table->integer('end_year')->nullable(); // Bitiş Yılı
            $table->decimal('rating', 3, 1); // Puan
            $table->string('age_limit')->nullable(); // Yaş Sınırı
            $table->string('status')->default('Devam Ediyor'); // Dizi Durumu
            $table->string('creator')->nullable(); // Yaratıcı / Yapımcı
            $table->text('cast')->nullable(); // Oyuncu Kadrosu
            $table->string('genre'); // Kategoriler
            $table->string('trailer_url')->nullable(); // Fragman Linki
            $table->text('description')->nullable(); // Dizi Konusu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};

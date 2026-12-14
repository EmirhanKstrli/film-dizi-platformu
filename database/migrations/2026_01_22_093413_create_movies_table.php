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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('name');    // Film ismi
            $table->string('original_name')->nullable(); // Orijinal isim (varsa)
            $table->string('image');   // Resim yolu veya URL
            $table->string('year');    // Yapım yılı
            $table->string('genre');   // Film türü
            $table->integer('duration')->nullable(); // Süre (dakika)
            $table->string('age_limit')->nullable(); // Yaş sınırı
            $table->float('rating');   // IMDb puanı
            $table->string('director')->nullable();    // Yönetmen
            $table->string('writer')->nullable();      // Senarist
            $table->text('cast')->nullable();          // Oyuncu Kadrosu (Uzun olabileceği için text)
            $table->text('description')->nullable(); // Açıklama
            $table->string('trailer_url')->nullable(); // Fragman URL'si
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};

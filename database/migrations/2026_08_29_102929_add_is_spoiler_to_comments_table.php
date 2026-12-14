<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration çalıştırıldığında tabloya yeni sütunu ekler.
     */
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Yorumun spoiler içerip içermediğini tutan alan
            // Varsayılan değer false (0) olarak ayarlandı, yani varsayılan olarak spoiler içermez.
            $table->boolean('is_spoiler')->default(false)->after('content');
        });
    }

    /**
     * Migration geri alındığında (rollback) sütunu siler.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('is_spoiler');
        });
    }
};
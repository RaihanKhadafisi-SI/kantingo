<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Contoh isi: "Senin,Rabu,Jumat". Kosong (null) berarti tersedia setiap hari.
            $table->string('hari_tersedia')->nullable()->after('tersedia');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('hari_tersedia');
        });
    }
};
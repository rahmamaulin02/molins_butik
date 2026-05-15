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
    Schema::table('pesanans', function (Blueprint $table) {
        // Kita ubah kolom status_bayar agar bisa menampung teks yang lebih panjang
        // Menggunakan string tanpa batas (default 255) sudah sangat cukup
        $table->string('status_bayar')->change();
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        // Jika ingin dikembalikan ke ukuran semula (misal 20 karakter)
        $table->string('status_bayar', 20)->change();
    });
}
};

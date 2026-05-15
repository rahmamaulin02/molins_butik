<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        // Cek apakah kolom 'bank' BELUM ada sebelum menambahkannya
        if (!Schema::hasColumn('pesanans', 'bank')) {
            $table->string('bank')->nullable()->after('pembayaran');
        }

        // Jika kamu ada kolom lain di file ini, lakukan hal yang sama
        if (!Schema::hasColumn('pesanans', 'va_number')) {
            $table->string('va_number')->nullable()->after('bank');
        }
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        // Hanya hapus jika kolomnya memang ada
        if (Schema::hasColumn('pesanans', 'bank')) {
            $table->dropColumn('bank');
        }
        if (Schema::hasColumn('pesanans', 'va_number')) {
            $table->dropColumn('va_number');
        }
    });
}
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
   {
       Schema::table('pesanans', function (Blueprint $table) {
           // Menambahkan kolom bukti_transfer jika belum ada
           if (!Schema::hasColumn('pesanans', 'bukti_transfer')) {
               $table->string('bukti_transfer')->nullable()->after('bank');
           }
           
           // Tambahkan juga kolom lain yang muncul di error tadi jika belum ada
           if (!Schema::hasColumn('pesanans', 'status_bayar')) {
               $table->string('status_bayar')->default('belum_bayar')->after('bukti_transfer');
           }
       });
   }

   public function down(): void
   {
       Schema::table('pesanans', function (Blueprint $table) {
           $table->dropColumn(['bukti_transfer', 'status_bayar']);
       });
   }
};

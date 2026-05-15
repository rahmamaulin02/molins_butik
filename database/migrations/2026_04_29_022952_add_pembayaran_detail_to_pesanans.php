<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('bank')->nullable()->after('pembayaran');
            $table->enum('status_bayar', ['belum_bayar', 'sudah_bayar'])->default('belum_bayar')->after('bank');
        });
    }

    public function down()
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['bank', 'status_bayar']);
        });
    }
};
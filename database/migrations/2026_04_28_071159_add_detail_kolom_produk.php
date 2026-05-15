<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->string('warna')->nullable()->after('kategori');
            $table->string('ukuran')->nullable()->after('warna');
            $table->text('deskripsi')->nullable()->after('ukuran');
        });
    }

    public function down()
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['warna', 'ukuran', 'deskripsi']);
        });
    }
};
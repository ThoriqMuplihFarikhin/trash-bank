<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('kas_transaksis', function (Blueprint $table) {
            $table->unsignedBigInteger('id_akun_kas')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kas_transaksis', function (Blueprint $table) {
            $table->unsignedBigInteger('id_akun_kas')->nullable(false)->change();
        });
    }
};

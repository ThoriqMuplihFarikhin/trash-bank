<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun_kas', function (Blueprint $table) {
            $table->id();

            $table->string('nama_akun');
            $table->enum('jenis', ['cash', 'bank']);
            $table->decimal('saldo_awal', 15, 2)->default(0);

            $table->boolean('status')->default(true); // aktif / nonaktif
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akun_kas');
    }
};

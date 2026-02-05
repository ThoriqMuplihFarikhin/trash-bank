<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toko_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko');
            $table->string('logo')->nullable();
            $table->text('alamat');
            $table->string('desa');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('no_telepon');
            $table->string('email')->nullable();
            $table->string('penanggung_jawab');
            $table->string('jam_operasional');
            $table->date('tanggal_berdiri')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toko_profiles');
    }
};

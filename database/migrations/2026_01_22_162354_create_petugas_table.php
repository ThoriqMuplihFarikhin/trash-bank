<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();

            // Relasi ke akun user
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nama');
            $table->string('no_hp')->nullable();
            $table->string('jabatan')->nullable();
            $table->date('tanggal_bergabung')->nullable();

            $table->boolean('status')->default(true); // aktif / nonaktif
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};

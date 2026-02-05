<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('id_kategori_sampah')
                ->constrained('kategori_sampahs')
                ->cascadeOnDelete();

            $table->decimal('harga', 12, 2);
            $table->string('satuan')->nullable(); // kg, gram, pcs, dll

            $table->text('keterangan')->nullable();
            $table->boolean('status')->default(true); // true = aktif, false = nonaktif

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampahs');
    }
};

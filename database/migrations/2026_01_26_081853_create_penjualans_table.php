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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_petugas')->constrained('petugas');
            $table->foreignId('id_pengepul')->constrained('pengepuls');
            $table->date('tanggal');
            $table->decimal('total_berat', 10, 2)->default(0);
            $table->decimal('total_nilai', 14, 2)->default(0);
            $table->string('status')->default('draft'); // draft, selesai, batal
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};

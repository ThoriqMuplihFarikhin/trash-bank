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
        Schema::create('stock_sampahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_sampah')->unique();
            $table->decimal('total_berat', 12, 3)->default(0);
            $table->timestamps();

            $table->foreign('id_sampah')
                ->references('id')
                ->on('sampahs')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_sampahs');
    }
};

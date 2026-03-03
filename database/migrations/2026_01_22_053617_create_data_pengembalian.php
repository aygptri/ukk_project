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
        Schema::create('data_pengembalian', function (Blueprint $table) {
    $table->id();

    $table->foreignId('peminjaman_id')
          ->constrained('data_peminjaman')
          ->cascadeOnDelete();

    $table->date('tanggal_kembali');
    $table->enum('kondisi_kembali',['baik','rusak']);
    $table->integer('denda')->default(0);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pengembalian');
    }
};

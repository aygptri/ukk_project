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
        Schema::create('data_peminjaman', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
          ->constrained('users');

    $table->foreignId('alat_id')
          ->constrained('alat');

    $table->date('tanggal_pinjam');
    $table->date('tanggal_rencana_kembali');

    $table->enum('status', [
        'menunggu',
        'disetujui',
        'ditolak',
        'dipinjam',
        'selesai'
    ])->default('menunggu');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_peminjaman');
    }
};

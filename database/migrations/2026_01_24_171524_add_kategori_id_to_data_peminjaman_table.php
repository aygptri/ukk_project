<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('data_peminjaman', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                  ->after('user_id')
                  ->constrained('kategori')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('data_peminjaman', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};


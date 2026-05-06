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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom hotel_id yang terhubung ke tabel hotels
            // constrained() memastikan ID hotel tersebut benar-benar ada
            // nullOnDelete() memastikan jika hotel dihapus, akun manager tidak ikut terhapus (hanya jadi null)
            $table->foreignId('hotel_id')
                  ->nullable()
                  ->after('role') // Meletakkan kolom setelah kolom 'role' agar rapi
                  ->constrained('hotels')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus foreign key dan kolom saat rollback
            $table->dropForeign(['hotel_id']);
            $table->dropColumn('hotel_id');
        });
    }
};
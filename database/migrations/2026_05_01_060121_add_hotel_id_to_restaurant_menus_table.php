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
        Schema::table('restaurant_menus', function (Blueprint $table) {
            // Menambahkan kolom hotel_id sebagai foreign key
            // constrained() memastikan ID tersebut harus ada di tabel hotels
            // onDelete('cascade') artinya jika hotel dihapus, menu terkait juga ikut terhapus
            $table->foreignId('hotel_id')->after('id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_menus', function (Blueprint $table) {
            // Menghapus constraint foreign key dan kolomnya jika migrasi di-rollback
            $table->dropForeign(['hotel_id']);
            $table->dropColumn('hotel_id');
        });
    }
};
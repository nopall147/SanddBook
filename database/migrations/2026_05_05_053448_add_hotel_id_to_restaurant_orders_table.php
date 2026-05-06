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
    Schema::table('restaurant_orders', function (Blueprint $table) {
        // Menambahkan hotel_id setelah id
        $table->foreignId('hotel_id')->after('id')->constrained('hotels')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('restaurant_orders', function (Blueprint $table) {
        $table->dropForeign(['hotel_id']);
        $table->dropColumn('hotel_id');
    });
}
};

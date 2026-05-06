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
            // Menambahkan kolom OTP (6 digit)
            $table->string('otp', 6)->nullable()->after('password');
            
            // Menambahkan kolom expiration untuk keamanan tambahan
            $table->timestamp('otp_expires_at')->nullable()->after('otp');
            
            // Menambahkan status verifikasi (opsional, tapi disarankan)
            $table->boolean('is_verified')->default(false)->after('otp_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn(['otp', 'otp_expires_at', 'is_verified']);
        });
    }
};
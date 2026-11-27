<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menyiapkan masuk lewat akun Google.
 *
 * Google hanya memberi nama, surel, dan foto. Nomor WhatsApp dan alamat tidak
 * ikut, padahal keduanya wajib untuk pengiriman. Karena itu kedua kolom itu
 * dibuat boleh kosong, dan pelanggan diminta melengkapinya sendiri sebelum
 * bisa menyelesaikan pesanan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('google_id');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->change();
            $table->text('address')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['google_id', 'avatar']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->string('phone', 20)->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
        });
    }
};

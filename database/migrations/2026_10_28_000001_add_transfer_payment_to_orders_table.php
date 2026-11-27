<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kolom pembayaran (COD dan transfer bank dengan unggah bukti).
// Di server kolom-kolom ini sudah dibuat langsung lewat phpMyAdmin,
// jadi setiap kolom diperiksa dulu: kalau sudah ada, tidak dibuat lagi.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 20)->default('cod')->after('status');
            }
            if (! Schema::hasColumn('orders', 'payment_status')) {
                // belum_bayar, menunggu_verifikasi, lunas, ditolak
                $table->string('payment_status', 30)->default('belum_bayar')->after('payment_method');
            }
            if (! Schema::hasColumn('orders', 'payment_proof')) {
                // path berkas bukti transfer di penyimpanan privat
                $table->string('payment_proof')->nullable()->after('payment_status');
            }
            if (! Schema::hasColumn('orders', 'payment_note')) {
                // alasan admin jika bukti transfer ditolak
                $table->string('payment_note')->nullable()->after('payment_proof');
            }
            if (! Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_status', 'payment_proof', 'payment_note', 'paid_at']);
        });
    }
};

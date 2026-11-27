<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable();
            $table->string('recipient_phone', 20)->nullable();
            $table->text('shipping_address')->nullable();
        });
        // Pesanan lama dibekukan memakai data pengiriman yang masih tersedia saat migrasi.
        DB::table('orders')->orderBy('id')->chunkById(200, function ($orders) {
            $customers = DB::table('customers')->whereIn('id', $orders->pluck('customer_id'))->get()->keyBy('id');
            foreach ($orders as $order) {
                $customer = $customers->get($order->customer_id);
                if ($customer) DB::table('orders')->where('id', $order->id)->update([
                    'recipient_name' => $customer->name,
                    'recipient_phone' => $customer->phone,
                    'shipping_address' => $customer->address,
                ]);
            }
        });
    }
    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['recipient_name', 'recipient_phone', 'shipping_address']));
    }
};

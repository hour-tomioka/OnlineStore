<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * total = subtotal - discount. Orders placed before promo codes existed
     * had no discount, so their subtotal is simply their total.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->decimal('subtotal', 10, 2)->default(0)->after('status');
            $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
            $table->foreignId('promo_code_id')->nullable()->after('discount')
                ->constrained()->nullOnDelete(); // deleting a code keeps the order
        });

        DB::table('orders')->lazyById()->each(function (object $order): void {
            DB::table('orders')->where('id', $order->id)->update([
                'subtotal' => $order->total,
                'discount' => 0,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('promo_code_id');
            $table->dropColumn(['subtotal', 'discount']);
        });
    }
};

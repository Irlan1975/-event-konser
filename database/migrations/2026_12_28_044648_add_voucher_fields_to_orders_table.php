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
            $table->foreignId('voucher_id')->nullable()->after('unique_code')->constrained('vouchers')->nullOnDelete();
            $table->string('voucher_code', 50)->nullable()->after('voucher_id');
            $table->decimal('subtotal', 12, 2)->nullable()->after('total');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal');
        });

        DB::table('orders')->update([
            'subtotal' => DB::raw('total'),
            'discount_amount' => 0,
        ]);

        Schema::table('orders', function (Blueprint $table) {
            $table->index('voucher_id');
            $table->index('voucher_code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('voucher_id');
            $table->dropColumn(['voucher_code', 'subtotal', 'discount_amount']);
        });
    }
};
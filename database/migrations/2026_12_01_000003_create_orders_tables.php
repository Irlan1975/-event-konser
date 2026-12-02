<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('concert_id')->constrained()->cascadeOnDelete();
            $table->string('order_code', 32)->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 30);
            $table->decimal('total', 12, 2);
            $table->unsignedInteger('unique_code')->default(0);
            $table->enum('status', [
                'pending',
                'waiting_verification',
                'paid',
                'rejected',
                'cancelled',
                'expired',
            ])->default('pending')->index();
            $table->string('payment_proof')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->dateTime('expired_at');
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['concert_id', 'status']);
            $table->index('expired_at');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('quantity');
            $table->decimal('price', 12, 2);
            $table->timestamps();

            $table->index('order_id');
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_code', 40)->unique();
            $table->string('holder_name');
            $table->dateTime('checked_in_at')->nullable();
            $table->timestamps();

            $table->index('checked_in_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

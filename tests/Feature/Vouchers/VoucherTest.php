<?php

use App\Models\Concert;
use App\Models\Order;
use App\Models\TicketCategory;
use App\Models\User;
use App\Models\Voucher;
use App\Services\ManualTransferGateway;
use App\Services\OrderService;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'pembeli', 'phone' => '08123456789']);
    $this->concert = Concert::create([
        'title' => 'Konser Test',
        'slug' => 'konser-test',
        'genre' => 'Pop',
        'description' => 'Desc',
        'venue' => 'Venue',
        'address' => 'Alamat',
        'city' => 'Jakarta',
        'start_at' => now()->addMonth(),
        'status' => 'published',
    ]);
    $this->category = TicketCategory::create([
        'concert_id' => $this->concert->id,
        'name' => 'Reguler',
        'price' => 100000,
        'stock' => 10,
    ]);
});

it('applies percentage voucher', function () {
    $voucher = Voucher::create([
        'code' => 'PCT10',
        'name' => 'Diskon 10%',
        'type' => 'percent',
        'value' => 10,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $order = app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 2],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'PCT10'
    );

    expect((float) $order->subtotal)->toBe(200000.0);
    expect((float) $order->discount_amount)->toBe(20000.0);
    expect((float) $order->total)->toBe(180000.0);
    expect($voucher->fresh()->used_count)->toBe(1);
});

it('applies fixed voucher with max discount', function () {
    Voucher::create([
        'code' => 'FIX50',
        'name' => 'Potongan 50k',
        'type' => 'fixed',
        'value' => 50000,
        'max_discount' => 30000,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $order = app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'FIX50'
    );

    expect((float) $order->discount_amount)->toBe(30000.0);
    expect((float) $order->total)->toBe(70000.0);
});

it('rejects invalid voucher code', function () {
    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'NOPE'
    ))->toThrow(ValidationException::class);
});

it('rejects expired voucher', function () {
    Voucher::create([
        'code' => 'OLD',
        'name' => 'Expired',
        'type' => 'fixed',
        'value' => 10000,
        'ends_at' => now()->subDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'OLD'
    ))->toThrow(ValidationException::class);
});

it('rejects not yet active voucher', function () {
    Voucher::create([
        'code' => 'FUTURE',
        'name' => 'Future',
        'type' => 'fixed',
        'value' => 10000,
        'starts_at' => now()->addDay(),
        'ends_at' => now()->addDays(2),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'FUTURE'
    ))->toThrow(ValidationException::class);
});

it('rejects when quota exhausted', function () {
    $voucher = Voucher::create([
        'code' => 'QUOTA',
        'name' => 'Quota',
        'type' => 'fixed',
        'value' => 10000,
        'quota' => 1,
        'used_count' => 1,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'QUOTA'
    ))->toThrow(ValidationException::class);
});

it('rejects when min purchase not met', function () {
    Voucher::create([
        'code' => 'MIN',
        'name' => 'Min',
        'type' => 'fixed',
        'value' => 10000,
        'min_purchase' => 500000,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'MIN'
    ))->toThrow(ValidationException::class);
});

it('enforces per user limit', function () {
    Voucher::create([
        'code' => 'LIMIT',
        'name' => 'Limit',
        'type' => 'fixed',
        'value' => 10000,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'LIMIT'
    );

    expect(fn () => app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'LIMIT'
    ))->toThrow(ValidationException::class);
});

it('restores quota on cancel', function () {
    $voucher = Voucher::create([
        'code' => 'CANCEL',
        'name' => 'Cancel',
        'type' => 'fixed',
        'value' => 10000,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $order = app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'CANCEL'
    );

    expect($voucher->fresh()->used_count)->toBe(1);

    app(OrderService::class)->cancel($order, Order::STATUS_CANCELLED);

    expect($voucher->fresh()->used_count)->toBe(0);
});

it('validates voucher endpoint', function () {
    Voucher::create([
        'code' => 'API10',
        'name' => 'API',
        'type' => 'percent',
        'value' => 10,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $response = $this->actingAs($this->user)->postJson(route('vouchers.validate'), [
        'concert_id' => $this->concert->id,
        'quantities' => [$this->category->id => 2],
        'voucher_code' => 'API10',
    ]);

    $response->assertOk();
    $response->assertJsonPath('discount', 20000);
    $response->assertJsonPath('total', 180000);
});

it('discount cannot exceed subtotal', function () {
    Voucher::create([
        'code' => 'BIG',
        'name' => 'Big',
        'type' => 'fixed',
        'value' => 999999,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $order = app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'BIG'
    );

    expect((float) $order->discount_amount)->toBe(100000.0);
    expect((float) $order->total)->toBe(0.0);
});

it('blocks second order after quota is used', function () {
    Voucher::create([
        'code' => 'ONCE',
        'name' => 'Once',
        'type' => 'fixed',
        'value' => 10000,
        'quota' => 1,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 5,
    ]);

    $other = User::factory()->create(['role' => 'pembeli', 'phone' => '08123456789']);

    app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'ONCE'
    );

    expect(fn () => app(OrderService::class)->create(
        $other,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $other->name, 'email' => $other->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'ONCE'
    ))->toThrow(ValidationException::class);
});

it('restores quota when order expires', function () {
    $voucher = Voucher::create([
        'code' => 'EXPIRE',
        'name' => 'Expire',
        'type' => 'fixed',
        'value' => 10000,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $order = app(OrderService::class)->create(
        $this->user,
        $this->concert,
        [$this->category->id => 1],
        ['name' => $this->user->name, 'email' => $this->user->email, 'phone' => '08123456789'],
        new ManualTransferGateway,
        'EXPIRE'
    );

    $order->update(['expired_at' => now()->subHour()]);
    app(OrderService::class)->expireOverdue();

    expect($order->fresh()->status)->toBe(Order::STATUS_EXPIRED);
    expect($voucher->fresh()->used_count)->toBe(0);
});

it('applies voucher through checkout route', function () {
    Voucher::create([
        'code' => 'CHECKOUT',
        'name' => 'Checkout',
        'type' => 'percent',
        'value' => 10,
        'ends_at' => now()->addDay(),
        'is_active' => true,
        'per_user_limit' => 1,
    ]);

    $response = $this->actingAs($this->user)->post(route('checkout.store', $this->concert), [
        'concert_id' => $this->concert->id,
        'quantities' => [$this->category->id => 1],
        'payment_method' => 'bank_transfer',
        'voucher_code' => 'CHECKOUT',
        'customer_name' => $this->user->name,
        'customer_email' => $this->user->email,
        'customer_phone' => '08123456789',
    ]);

    $response->assertRedirect();
    $order = Order::query()->latest('id')->first();

    expect($order)->not->toBeNull();
    expect($order->voucher_code)->toBe('CHECKOUT');
    expect((float) $order->discount_amount)->toBe(10000.0);
    expect((float) $order->total)->toBe(90000.0);
});

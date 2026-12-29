<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $user_id
 * @property int $concert_id
 * @property string $order_code
 * @property string $customer_name
 * @property string $customer_email
 * @property string $customer_phone
 * @property string $total
 * @property int $unique_code
 * @property string $status
 * @property string|null $payment_proof
 * @property string|null $rejection_reason
 * @property Carbon $expired_at
 * @property Carbon|null $paid_at
 * @property Carbon $created_at
 */
#[Fillable([
    'user_id', 'concert_id', 'order_code', 'customer_name', 'customer_email',
    'customer_phone', 'total', 'unique_code', 'payment_method', 'payment_reference',
    'payment_url', 'status', 'payment_proof', 'rejection_reason', 'expired_at', 'paid_at',
    'voucher_id', 'voucher_code', 'subtotal', 'discount_amount',
])]
class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_WAITING = 'waiting_verification';

    public const STATUS_PAID = 'paid';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'unique_code' => 'integer',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Concert, $this>
     */
    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    /**
     * @return BelongsTo<Voucher, $this>
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasManyThrough<Ticket, OrderItem, $this>
     */
    public function tickets(): HasManyThrough
    {
        return $this->hasManyThrough(Ticket::class, OrderItem::class);
    }

    public function grandTotal(): float
    {
        return (float) $this->total + (float) $this->unique_code;
    }

    public function totalQuantity(): int
    {
        return (int) ($this->relationLoaded('items')
            ? $this->items->sum('quantity')
            : $this->items()->sum('quantity'));
    }

    public function isPendingPayment(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isAwaitingVerification(): bool
    {
        return $this->status === self::STATUS_WAITING;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING, self::STATUS_WAITING, self::STATUS_REJECTED,
        ], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_WAITING => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Lunas',
            self::STATUS_REJECTED => 'Pembayaran Ditolak',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'border-amber-400/40 bg-amber-400/10 text-amber-300',
            self::STATUS_WAITING => 'border-sky-400/40 bg-sky-400/10 text-sky-300',
            self::STATUS_PAID => 'border-neon/40 bg-neon/10 text-neon',
            self::STATUS_REJECTED => 'border-rose-400/40 bg-rose-400/10 text-rose-300',
            default => 'border-white/20 bg-white/5 text-zinc-400',
        };
    }

    public function paymentProofUrl(): ?string
    {
        return $this->payment_proof ? Storage::disk('public')->url($this->payment_proof) : null;
    }

    public static function generateOrderCode(): string
    {
        do {
            $code = 'TIX-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (static::query()->where('order_code', $code)->exists());

        return $code;
    }
}

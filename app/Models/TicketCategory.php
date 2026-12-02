<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $concert_id
 * @property string $name
 * @property string $price
 * @property int $stock
 * @property Carbon|null $sale_start
 * @property Carbon|null $sale_end
 * @property string|null $description
 */
#[Fillable(['concert_id', 'name', 'price', 'stock', 'sale_start', 'sale_end', 'description'])]
class TicketCategory extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'sale_start' => 'datetime',
            'sale_end' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Concert, $this>
     */
    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isOnSale(): bool
    {
        $now = now();

        if ($this->sale_start && $now->lt($this->sale_start)) {
            return false;
        }

        if ($this->sale_end && $now->gt($this->sale_end)) {
            return false;
        }

        return $this->stock > 0;
    }

    public function saleStatusLabel(): string
    {
        if ($this->stock <= 0) {
            return 'Sold Out';
        }

        if ($this->sale_start && now()->lt($this->sale_start)) {
            return 'Belum Dibuka';
        }

        if ($this->sale_end && now()->gt($this->sale_end)) {
            return 'Penjualan Berakhir';
        }

        return 'Tersedia';
    }
}

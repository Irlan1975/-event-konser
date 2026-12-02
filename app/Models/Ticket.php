<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $order_item_id
 * @property string $ticket_code
 * @property string $holder_name
 * @property Carbon|null $checked_in_at
 */
#[Fillable(['order_item_id', 'ticket_code', 'holder_name', 'checked_in_at'])]
class Ticket extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<OrderItem, $this>
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * @param  Builder<Ticket>  $query
     */
    public function scopeCheckedIn(Builder $query): void
    {
        $query->whereNotNull('checked_in_at');
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }

    public static function generateCode(): string
    {
        do {
            $code = 'TKT-'.strtoupper(bin2hex(random_bytes(5)));
        } while (static::query()->where('ticket_code', $code)->exists());

        return $code;
    }
}

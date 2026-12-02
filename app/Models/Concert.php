<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $genre
 * @property string $description
 * @property string|null $poster
 * @property string $venue
 * @property string $address
 * @property string $city
 * @property string|null $map_url
 * @property Carbon $start_at
 * @property Carbon|null $end_at
 * @property string $status
 * @property array<int, array<string, string>>|null $rundown
 * @property array<int, array<string, string>>|null $faqs
 * @property string|null $terms
 */
#[Fillable([
    'title', 'slug', 'genre', 'description', 'poster', 'venue', 'address', 'city',
    'map_url', 'start_at', 'end_at', 'status', 'rundown', 'faqs', 'terms',
])]
class Concert extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'rundown' => 'array',
            'faqs' => 'array',
        ];
    }

    /**
     * @return HasMany<Artist, $this>
     */
    public function artists(): HasMany
    {
        return $this->hasMany(Artist::class)->orderBy('perform_at');
    }

    /**
     * @return HasMany<TicketCategory, $this>
     */
    public function ticketCategories(): HasMany
    {
        return $this->hasMany(TicketCategory::class)->orderBy('price');
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * @param  Builder<Concert>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * @param  Builder<Concert>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('start_at', '>=', now());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function posterUrl(): ?string
    {
        return $this->poster ? Storage::disk('public')->url($this->poster) : null;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function minimumPrice(): ?float
    {
        $price = $this->relationLoaded('ticketCategories')
            ? $this->ticketCategories->min('price')
            : $this->ticketCategories()->min('price');

        return $price !== null ? (float) $price : null;
    }

    public function availableStock(): int
    {
        return (int) ($this->relationLoaded('ticketCategories')
            ? $this->ticketCategories->sum('stock')
            : $this->ticketCategories()->sum('stock'));
    }

    public function isSoldOut(): bool
    {
        return $this->availableStock() <= 0;
    }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'konser';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

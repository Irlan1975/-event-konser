<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $concert_id
 * @property string $name
 * @property string|null $photo
 * @property Carbon|null $perform_at
 */
#[Fillable(['concert_id', 'name', 'photo', 'perform_at'])]
class Artist extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'perform_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Concert, $this>
     */
    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}

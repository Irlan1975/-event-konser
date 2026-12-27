<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:80'],
            'genre' => ['nullable', 'string', 'max:80'],
            'tanggal' => ['nullable', 'date'],
            'waktu' => ['nullable', 'in:upcoming,past'],
            'sort' => ['nullable', 'in:terdekat,terjauh,termurah,termahal,nama'],
        ]);

        $waktu = $filters['waktu'] ?? 'upcoming';
        $sort = $filters['sort'] ?? ($waktu === 'past' ? 'terjauh' : 'terdekat');

        $query = Concert::query()
            ->published()
            ->with(['ticketCategories', 'artists'])
            ->when($waktu === 'past', fn (Builder $q) => $q->where('start_at', '<', now()), fn (Builder $q) => $q->where('start_at', '>=', now()))
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhereHas('artists', fn (Builder $artists) => $artists->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['kota'] ?? null, fn (Builder $query, string $city) => $query->where('city', $city))
            ->when($filters['genre'] ?? null, fn (Builder $query, string $genre) => $query->where('genre', $genre))
            ->when($filters['tanggal'] ?? null, fn (Builder $query, string $date) => $query->whereDate('start_at', $date));

        match ($sort) {
            'terjauh' => $query->orderByDesc('start_at'),
            'termurah' => $query->orderByRaw('(select min(price) from ticket_categories where ticket_categories.concert_id = concerts.id) asc')->orderBy('start_at'),
            'termahal' => $query->orderByRaw('(select max(price) from ticket_categories where ticket_categories.concert_id = concerts.id) desc')->orderBy('start_at'),
            'nama' => $query->orderBy('title'),
            default => $query->orderBy('start_at'),
        };

        $concerts = $query->paginate(9)->withQueryString();

        $cities = Concert::query()->published()->distinct()->orderBy('city')->pluck('city');
        $genres = Concert::query()->published()->distinct()->orderBy('genre')->pluck('genre');
        $upcomingCount = Concert::query()->published()->upcoming()->count();
        $pastCount = Concert::query()->published()->past()->count();

        return view('concerts.index', compact(
            'concerts', 'cities', 'genres', 'filters', 'waktu', 'sort', 'upcomingCount', 'pastCount',
        ));
    }

    public function show(Concert $concert): View
    {
        abort_unless($concert->isPublished(), 404);

        $concert->load(['artists', 'ticketCategories']);

        $related = Concert::query()
            ->published()
            ->upcoming()
            ->whereKeyNot($concert->id)
            ->when($concert->genre, fn (Builder $query) => $query->where('genre', $concert->genre))
            ->with(['ticketCategories', 'artists'])
            ->orderBy('start_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $related = $related->concat(
                Concert::query()
                    ->published()
                    ->upcoming()
                    ->whereKeyNot($concert->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->with(['ticketCategories', 'artists'])
                    ->orderBy('start_at')
                    ->take(3 - $related->count())
                    ->get()
            )->values();
        }

        return view('concerts.show', compact('concert', 'related'));
    }
}

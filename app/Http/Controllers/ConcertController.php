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
        ]);

        $concerts = Concert::query()
            ->published()
            ->upcoming()
            ->with(['ticketCategories', 'artists'])
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when($filters['kota'] ?? null, fn (Builder $query, string $city) => $query->where('city', $city))
            ->when($filters['genre'] ?? null, fn (Builder $query, string $genre) => $query->where('genre', $genre))
            ->when($filters['tanggal'] ?? null, fn (Builder $query, string $date) => $query->whereDate('start_at', $date))
            ->orderBy('start_at')
            ->paginate(9)
            ->withQueryString();

        $cities = Concert::query()->published()->upcoming()->distinct()->orderBy('city')->pluck('city');
        $genres = Concert::query()->published()->upcoming()->distinct()->orderBy('genre')->pluck('genre');

        return view('concerts.index', compact('concerts', 'cities', 'genres', 'filters'));
    }

    public function show(Concert $concert): View
    {
        abort_unless($concert->isPublished(), 404);

        $concert->load(['artists', 'ticketCategories']);

        $related = Concert::query()
            ->published()
            ->upcoming()
            ->whereKeyNot($concert->id)
            ->where('genre', $concert->genre)
            ->with('ticketCategories')
            ->orderBy('start_at')
            ->take(3)
            ->get();

        return view('concerts.show', compact('concert', 'related'));
    }
}

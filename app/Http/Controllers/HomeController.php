<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Concert;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $upcoming = Concert::query()
            ->published()
            ->upcoming()
            ->with(['ticketCategories', 'artists'])
            ->orderBy('start_at')
            ->get();

        $real = $upcoming->where('is_demo', false)->values();

        $hero = $real->firstWhere('slug', 'bigbang-2026-2027-world-tour-xx-cosmos-in-jakarta')
            ?? $real->first()
            ?? $upcoming->first();

        $restReal = $real->reject(fn (Concert $concert): bool => $hero && $concert->id === $hero->id)->values();

        $featured = $restReal->take(3);
        $trending = $restReal->slice(3, 3)->values();

        $upcomingList = $upcoming
            ->reject(fn (Concert $concert): bool => $hero && $concert->id === $hero->id)
            ->values();

        $categories = $real
            ->groupBy('genre')
            ->map(fn ($group, string $genre): array => [
                'name' => $genre,
                'count' => $group->count(),
                'from' => $group->min('start_at'),
                'city' => $group->first()->city,
            ])
            ->sortByDesc('count')
            ->values();

        $artists = Artist::query()
            ->whereHas('concert', fn ($query) => $query->published()->upcoming()->where('is_demo', false))
            ->with(['concert' => fn ($query) => $query->with('ticketCategories')])
            ->orderBy('perform_at')
            ->take(10)
            ->get();

        $cities = $upcoming->pluck('city')->unique()->values();

        return view('home', [
            'hero' => $hero,
            'featured' => $featured,
            'trending' => $trending,
            'upcomingList' => $upcomingList,
            'categories' => $categories,
            'artists' => $artists,
            'cities' => $cities,
            'realCount' => $real->count(),
            'pastCount' => Concert::query()->published()->past()->count(),
        ]);
    }
}

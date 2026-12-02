<?php

namespace App\Http\Controllers;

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

        $hero = $upcoming->first();
        $featured = $upcoming->take(3);

        return view('home', [
            'hero' => $hero,
            'featured' => $featured,
            'upcoming' => $upcoming->skip(3)->take(6),
        ]);
    }
}

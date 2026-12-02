<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArtistRequest;
use App\Models\Artist;
use App\Models\Concert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ArtistController extends Controller
{
    public function store(StoreArtistRequest $request, Concert $concert): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('artists', 'public');
        }

        $concert->artists()->create($data);

        return back()->with('success', 'Artis berhasil ditambahkan ke lineup.');
    }

    public function update(StoreArtistRequest $request, Concert $concert, Artist $artist): RedirectResponse
    {
        abort_unless($artist->concert_id === $concert->id, 404);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('artists', 'public');

            if ($artist->photo) {
                Storage::disk('public')->delete($artist->photo);
            }
        }

        $artist->update($data);

        return back()->with('success', 'Data artis berhasil diperbarui.');
    }

    public function destroy(Concert $concert, Artist $artist): RedirectResponse
    {
        abort_unless($artist->concert_id === $concert->id, 404);

        if ($artist->photo) {
            Storage::disk('public')->delete($artist->photo);
        }

        $artist->delete();

        return back()->with('success', 'Artis berhasil dihapus dari lineup.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketCategoryRequest;
use App\Models\Concert;
use App\Models\TicketCategory;
use Illuminate\Http\RedirectResponse;

class TicketCategoryController extends Controller
{
    public function store(StoreTicketCategoryRequest $request, Concert $concert): RedirectResponse
    {
        $concert->ticketCategories()->create($request->validated());

        return back()->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(StoreTicketCategoryRequest $request, Concert $concert, TicketCategory $ticketCategory): RedirectResponse
    {
        abort_unless($ticketCategory->concert_id === $concert->id, 404);

        $ticketCategory->update($request->validated());

        return back()->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function destroy(Concert $concert, TicketCategory $ticketCategory): RedirectResponse
    {
        abort_unless($ticketCategory->concert_id === $concert->id, 404);

        if ($ticketCategory->orderItems()->exists()) {
            return back()->with('error', 'Kategori tiket ini sudah memiliki transaksi sehingga tidak dapat dihapus.');
        }

        $ticketCategory->delete();

        return back()->with('success', 'Kategori tiket berhasil dihapus.');
    }
}

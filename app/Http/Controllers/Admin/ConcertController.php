<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConcertRequest;
use App\Http\Requests\UpdateConcertRequest;
use App\Models\Concert;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:draft,published'],
        ]);

        $concerts = Concert::query()
            ->withCount(['orders', 'ticketCategories', 'artists'])
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(fn (Builder $query) => $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%"));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest('start_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.concerts.index', compact('concerts', 'filters'));
    }

    public function create(): View
    {
        return view('admin.concerts.create', [
            'concert' => new Concert([
                'status' => Concert::STATUS_DRAFT,
                'start_at' => now()->addMonth(),
            ]),
        ]);
    }

    public function store(StoreConcertRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $data['slug'] = Concert::generateSlug($data['title']);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $concert = Concert::create($data);

        return redirect()
            ->route('admin.concerts.edit', $concert)
            ->with('success', 'Konser berhasil dibuat. Tambahkan lineup dan kategori tiket.');
    }

    public function edit(Concert $concert): View
    {
        $concert->load(['artists', 'ticketCategories']);

        return view('admin.concerts.edit', compact('concert'));
    }

    public function update(UpdateConcertRequest $request, Concert $concert): RedirectResponse
    {
        $data = $this->prepareData($request->validated());

        if ($concert->title !== $data['title']) {
            $data['slug'] = Concert::generateSlug($data['title'], $concert->id);
        }

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');

            if ($concert->poster) {
                Storage::disk('public')->delete($concert->poster);
            }
        }

        $concert->update($data);

        return back()->with('success', 'Detail konser berhasil diperbarui.');
    }

    public function destroy(Concert $concert): RedirectResponse
    {
        if ($concert->orders()->where('status', Order::STATUS_PAID)->exists()) {
            return back()->with('error', 'Konser ini sudah memiliki pesanan lunas sehingga tidak dapat dihapus.');
        }

        if ($concert->poster) {
            Storage::disk('public')->delete($concert->poster);
        }

        $concert->delete();

        return redirect()->route('admin.concerts.index')->with('success', 'Konser berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareData(array $data): array
    {
        unset($data['poster']);

        $data['is_demo'] = (bool) ($data['is_demo'] ?? false);

        $rundown = is_array($data['rundown'] ?? null) ? $data['rundown'] : [];
        $rows = [];

        foreach ($rundown as $row) {
            $row = is_array($row) ? $row : [];
            $activity = trim((string) ($row['activity'] ?? ''));

            if ($activity === '') {
                continue;
            }

            $rows[] = [
                'time' => trim((string) ($row['time'] ?? '')),
                'activity' => $activity,
            ];
        }

        $data['rundown'] = $rows;

        $faqs = is_array($data['faqs'] ?? null) ? $data['faqs'] : [];
        $faqRows = [];

        foreach ($faqs as $faq) {
            $faq = is_array($faq) ? $faq : [];
            $question = trim((string) ($faq['question'] ?? ''));
            $answer = trim((string) ($faq['answer'] ?? ''));

            if ($question === '' || $answer === '') {
                continue;
            }

            $faqRows[] = ['question' => $question, 'answer' => $answer];
        }

        $data['faqs'] = $faqRows;

        return $data;
    }
}

@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3" role="navigation" aria-label="Navigasi halaman">
        <div class="text-xs text-zinc-500">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg border border-white/10 px-3 py-2 text-xs text-zinc-600">← Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs text-zinc-300 transition hover:border-neon hover:text-neon" rel="prev">← Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-2 text-xs text-zinc-600">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="rounded-lg bg-neon px-3 py-2 text-xs font-bold text-ink">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs text-zinc-300 transition hover:border-neon hover:text-neon">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs text-zinc-300 transition hover:border-neon hover:text-neon" rel="next">Berikutnya →</a>
            @else
                <span class="rounded-lg border border-white/10 px-3 py-2 text-xs text-zinc-600">Berikutnya →</span>
            @endif
        </div>
    </nav>
@endif

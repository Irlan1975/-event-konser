@props(['concert', 'variant' => 'default'])

@php
    $isPast = $concert->isPast();
    $soldOut = ! $isPast && $concert->isSoldOut();
    $minPrice = $concert->minimumPrice();
@endphp

<a href="{{ route('concerts.show', $concert) }}"
   class="group card neon-border flex flex-col overflow-hidden">
    <div class="relative aspect-[4/5] overflow-hidden bg-ink-soft">
        <x-poster :concert="$concert" class="transition duration-500 group-hover:scale-[1.03]" />
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-ink/90 to-transparent"></div>

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if ($concert->isDemo())
                <span class="badge border-amber-400/50 bg-ink/85 text-amber-200 backdrop-blur">Demo</span>
            @else
                <span class="badge border-white/20 bg-ink/80 text-zinc-100 backdrop-blur">{{ $concert->genre }}</span>
            @endif
        </div>

        @if ($isPast)
            <span class="badge absolute top-3 right-3 border-white/20 bg-ink/85 text-zinc-300 backdrop-blur">Sudah Lewat</span>
        @elseif ($soldOut)
            <span class="badge absolute top-3 right-3 border-rose-400/40 bg-ink/85 text-rose-200 backdrop-blur">Sold Out</span>
        @endif

        <div class="absolute inset-x-3 bottom-3 flex items-center justify-between text-[11px] font-bold tracking-wider text-white uppercase">
            <span>{{ $concert->start_at->translatedFormat('d M Y') }}</span>
            <span class="text-neon">{{ $concert->city }}</span>
        </div>
    </div>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <h3 class="font-display line-clamp-2 text-lg leading-tight text-white transition-colors group-hover:text-neon">
            {{ $concert->title }}
        </h3>
        <p class="mt-1.5 line-clamp-1 text-xs text-zinc-400">{{ $concert->venue }}</p>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-line pt-4 mt-4">
            <div>
                <p class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase">
                    {{ $concert->isExternal() ? 'Harga resmi mulai' : 'Mulai dari' }}
                </p>
                <p class="mt-0.5 text-sm font-bold text-white">
                    @if ($minPrice !== null && $minPrice > 0)
                        <x-rupiah :value="$minPrice" />
                    @else
                        <span class="text-xs font-medium text-zinc-400">Belum diumumkan</span>
                    @endif
                </p>
            </div>
            <span class="text-[11px] font-bold tracking-widest text-neon uppercase">Detail →</span>
        </div>
    </div>
</a>

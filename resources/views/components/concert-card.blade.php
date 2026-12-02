@props(['concert'])

@php
    $soldOut = $concert->isSoldOut();
    $minPrice = $concert->minimumPrice();
@endphp

<a href="{{ route('concerts.show', $concert) }}"
   class="group card neon-border flex flex-col overflow-hidden">
    <div class="relative aspect-[16/10] overflow-hidden">
        <x-poster :concert="$concert" class="transition duration-500 group-hover:scale-105" />
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-ink to-transparent"></div>
        <span class="badge absolute top-3 left-3 border-white/20 bg-ink/70 text-zinc-200 backdrop-blur">{{ $concert->genre }}</span>
        @if ($soldOut)
            <span class="badge absolute top-3 right-3 border-rose-400/40 bg-rose-500/20 text-rose-200">Sold Out</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-bold tracking-widest text-neon uppercase">
            {{ $concert->start_at->translatedFormat('d M Y • H:i') }} WIB
        </p>
        <h3 class="font-display mt-2 line-clamp-2 text-2xl leading-tight text-white uppercase group-hover:text-neon">
            {{ $concert->title }}
        </h3>
        <p class="mt-2 line-clamp-1 text-sm text-zinc-400">{{ $concert->venue }}, {{ $concert->city }}</p>

        <div class="mt-auto flex items-end justify-between pt-5">
            <div>
                <p class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase">Mulai dari</p>
                <p class="text-lg font-bold text-white">
                    @if ($minPrice !== null)
                        <x-rupiah :value="$minPrice" />
                    @else
                        —
                    @endif
                </p>
            </div>
            <span class="text-xs font-bold tracking-widest text-neon uppercase">Detail →</span>
        </div>
    </div>
</a>

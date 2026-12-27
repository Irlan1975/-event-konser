@props(['concert', 'class' => '', 'eager' => false])

@if ($concert->posterUrl())
    <img src="{{ $concert->posterUrl() }}" alt="Poster {{ $concert->title }}"
         @if ($eager) loading="eager" fetchpriority="high" @else loading="lazy" @endif
         class="h-full w-full object-cover {{ $class }}">
@else
    <div class="relative flex h-full w-full flex-col justify-between overflow-hidden bg-ink-soft p-5 text-left {{ $class }}" aria-label="Poster {{ $concert->title }}">
        <div class="absolute inset-x-0 top-0 h-1 bg-neon"></div>
        <div class="flex items-center justify-between text-[10px] font-bold tracking-[0.28em] text-neon uppercase">
            <span>{{ $concert->genre }}</span>
            <span>{{ $concert->start_at->format('Y') }}</span>
        </div>
        <div class="relative">
            <div class="mb-3 h-px w-12 bg-neon"></div>
            <p class="font-display text-2xl leading-[1.05] text-white sm:text-3xl">{{ $concert->title }}</p>
            <p class="mt-3 text-[11px] font-semibold tracking-[0.18em] text-zinc-400 uppercase">{{ $concert->city }}</p>
        </div>
        <div class="flex items-end justify-between text-[10px] font-semibold tracking-[0.2em] text-zinc-500 uppercase">
            <span>{{ $concert->start_at->translatedFormat('d M Y') }}</span>
            <span class="text-neon">NeonTix</span>
        </div>
    </div>
@endif

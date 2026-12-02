@props(['concert', 'class' => ''])

@if ($concert->posterUrl())
    <img src="{{ $concert->posterUrl() }}" alt="Poster {{ $concert->title }}" loading="lazy"
         class="h-full w-full object-cover {{ $class }}">
@else
    <div class="relative flex h-full w-full flex-col justify-end overflow-hidden bg-gradient-to-br from-neon-purple/40 via-ink to-neon-pink/30 p-5 {{ $class }}">
        <div class="absolute -top-8 -right-6 h-32 w-32 rounded-full bg-neon/20 blur-2xl"></div>
        <p class="text-[10px] font-bold tracking-[0.3em] text-neon uppercase">{{ $concert->genre }}</p>
        <p class="font-display mt-1 text-3xl leading-none text-white uppercase">{{ $concert->title }}</p>
    </div>
@endif

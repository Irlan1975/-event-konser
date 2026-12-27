@props(['class' => 'h-9 w-9', 'textClass' => 'text-xl'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="grid {{ $class }} shrink-0 place-items-center rounded-lg bg-neon text-ink">
        <svg class="h-[58%] w-[58%]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 8.5A2.5 2.5 0 0 0 4 15.5V19h16v-3.5a2.5 2.5 0 0 1 0-7V5H4v3.5Z" fill="currentColor"/>
            <path d="M9.5 8.5 14 12l-4.5 3.5v-7Z" fill="#09090B"/>
        </svg>
    </span>
    <span class="font-display {{ $textClass }} leading-none tracking-tight text-white">NEON<span class="text-neon">TIX</span></span>
</span>

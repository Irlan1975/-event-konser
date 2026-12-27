<footer class="mt-20 border-t border-line bg-ink-soft">
    <div class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-12 lg:px-8">
        <div class="md:col-span-5">
            <x-brand />
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-zinc-400">
                Platform tiket konser dengan e-ticket QR code. Temukan event resmi, pilih kategori, dan masuk venue tanpa antre panjang.
            </p>
            <p class="mt-4 max-w-sm text-xs leading-relaxed text-zinc-500">
                Jadwal, harga, dan tautan event resmi mengacu pada sumber resmi promoter. Event berlabel DEMO adalah data demonstrasi, bukan event nyata.
            </p>
        </div>
        <div class="md:col-span-2">
            <h3 class="text-xs font-bold tracking-widest text-zinc-500 uppercase">Jelajahi</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-300">
                <li><a href="{{ route('concerts.index') }}" class="link-quiet">Semua Konser</a></li>
                <li><a href="{{ route('concerts.index', ['waktu' => 'upcoming']) }}" class="link-quiet">Konser Mendatang</a></li>
                <li><a href="{{ route('concerts.index', ['waktu' => 'past']) }}" class="link-quiet">Konser Lampau</a></li>
            </ul>
        </div>
        <div class="md:col-span-2">
            <h3 class="text-xs font-bold tracking-widest text-zinc-500 uppercase">Akun</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-300">
                @auth
                    <li><a href="{{ route('orders.index') }}" class="link-quiet">Pesanan Saya</a></li>
                    <li><a href="{{ route('tickets.index') }}" class="link-quiet">E-Ticket</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="link-quiet">Profil</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="link-quiet">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="link-quiet">Daftar Akun</a></li>
                @endauth
            </ul>
        </div>
        <div class="md:col-span-3">
            <h3 class="text-xs font-bold tracking-widest text-zinc-500 uppercase">Bantuan</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-300">
                <li class="text-zinc-400">Senin–Jumat, 09.00–18.00 WIB</li>
                <li><a href="mailto:halo@neontix.id" class="link-quiet">halo@neontix.id</a></li>
                <li class="text-zinc-400">+62 812 0000 1234</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-line">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-zinc-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>© {{ now()->year }} NeonTix. Semua harga mengikuti ketentuan promoter.</p>
            <p>Dibuat untuk pengalaman menonton konser yang lebih mudah.</p>
        </div>
    </div>
</footer>

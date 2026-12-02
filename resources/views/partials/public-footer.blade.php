<footer class="mt-20 border-t border-white/10 bg-ink-soft/60">
    <div class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-4 lg:px-8">
        <div class="md:col-span-2">
            <span class="font-display text-3xl tracking-wider text-white">NEON<span class="text-neon">TIX</span></span>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-zinc-400">
                Platform penjualan tiket konser dengan e-ticket QR code. Beli tiket favoritmu, tunjukkan QR di pintu masuk, dan nikmati konsernya.
            </p>
        </div>
        <div>
            <h3 class="text-xs font-bold tracking-widest text-zinc-500 uppercase">Jelajahi</h3>
            <ul class="mt-4 space-y-2 text-sm text-zinc-300">
                <li><a href="{{ route('concerts.index') }}" class="hover:text-neon">Semua Konser</a></li>
                @auth
                    <li><a href="{{ route('orders.index') }}" class="hover:text-neon">Pesanan Saya</a></li>
                    <li><a href="{{ route('tickets.index') }}" class="hover:text-neon">E-Ticket</a></li>
                @else
                    <li><a href="{{ route('register') }}" class="hover:text-neon">Daftar Akun</a></li>
                @endauth
            </ul>
        </div>
        <div>
            <h3 class="text-xs font-bold tracking-widest text-zinc-500 uppercase">Bantuan</h3>
            <ul class="mt-4 space-y-2 text-sm text-zinc-300">
                <li><span class="text-zinc-400">Senin–Jumat, 09.00–18.00 WIB</span></li>
                <li><a href="mailto:halo@neontix.id" class="hover:text-neon">halo@neontix.id</a></li>
                <li><span class="text-zinc-400">+62 812 0000 1234</span></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/5 px-4 py-5 text-center text-xs text-zinc-500">
        © {{ now()->year }} NeonTix. Semua harga sudah termasuk pajak.
    </div>
</footer>

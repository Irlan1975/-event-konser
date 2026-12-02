@extends('layouts.public')

@section('title', 'Checkout — '.$concert->title)

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8"
         x-data="{
            max: {{ $maxTickets }},
            items: {{ \Illuminate\Support\Js::from($categories->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'price' => (float) $category->price,
                'stock' => (int) $category->stock,
                'qty' => 0,
            ])->values()) }},
            totalTickets() { return this.items.reduce((sum, item) => sum + item.qty, 0); },
            totalPrice() { return this.items.reduce((sum, item) => sum + item.qty * item.price, 0); },
            add(item) {
                if (this.totalTickets() >= this.max || item.qty >= item.stock) return;
                item.qty++;
            },
            remove(item) { if (item.qty > 0) item.qty--; },
            format(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); }
         }">
        <nav class="mb-6 flex items-center gap-2 text-xs text-zinc-500">
            <a href="{{ route('concerts.show', $concert) }}" class="hover:text-neon">{{ $concert->title }}</a>
            <span>/</span>
            <span class="text-zinc-300">Checkout</span>
        </nav>

        <h1 class="font-display text-5xl text-white uppercase">Checkout</h1>
        <p class="mt-2 text-sm text-zinc-400">Pilih jumlah tiket dan lengkapi data pemilik tiket.</p>

        <form method="POST" action="{{ route('checkout.store', $concert) }}" class="mt-8 grid gap-6 lg:grid-cols-5">
            @csrf

            <div class="space-y-6 lg:col-span-3">
                <div class="card p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">1. Pilih Tiket</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($categories as $category)
                            @php $available = $category->isOnSale(); @endphp
                            <div class="rounded-xl border border-white/10 bg-ink-soft p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-white">{{ $category->name }}</p>
                                        <p class="text-sm text-neon"><x-rupiah :value="$category->price" /></p>
                                        <p class="mt-1 text-xs text-zinc-500">
                                            @if ($available)
                                                Sisa {{ $category->stock }} tiket
                                            @else
                                                {{ $category->saleStatusLabel() }}
                                            @endif
                                        </p>
                                    </div>

                                    @if ($available)
                                        <div class="flex items-center gap-2" x-data>
                                            <template x-for="(item, index) in items.filter(i => i.id === {{ $category->id }})" :key="item.id">
                                                <div class="flex items-center gap-1 rounded-full border border-white/15 bg-panel p-1">
                                                    <button type="button" @click="remove(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition hover:bg-white/10">−</button>
                                                    <span class="w-8 text-center text-sm font-bold text-white" x-text="item.qty"></span>
                                                    <button type="button" @click="add(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition hover:bg-white/10 disabled:opacity-30"
                                                            :disabled="totalTickets() >= max || item.qty >= item.stock">+</button>
                                                </div>
                                            </template>
                                        </div>
                                    @else
                                        <span class="badge border-white/15 bg-white/5 text-zinc-500">Tidak tersedia</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-zinc-400">Belum ada kategori tiket yang dapat dibeli.</p>
                        @endforelse
                    </div>

                    <p class="mt-3 text-xs text-zinc-500">
                        Maksimal <span class="font-semibold text-zinc-300">{{ $maxTickets }}</span> tiket per transaksi.
                        Stok akan dicek ulang saat pesanan dibuat.
                    </p>
                </div>

                <div class="card p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">2. Data Pemilik Tiket</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="label" for="customer_name">Nama lengkap</label>
                            <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $customer['name']) }}" required class="field" placeholder="Sesuai KTP / identitas">
                        </div>
                        <div>
                            <label class="label" for="customer_email">Email</label>
                            <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $customer['email']) }}" required class="field" placeholder="nama@email.com">
                        </div>
                        <div>
                            <label class="label" for="customer_phone">No. WhatsApp</label>
                            <input id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone', $customer['phone']) }}" required class="field" placeholder="0812xxxxxxx">
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-zinc-500">E-ticket akan diterbitkan atas nama ini dan wajib ditunjukkan saat check-in.</p>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="card sticky top-24 p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Ringkasan Pesanan</h2>

                    <div class="mt-4 rounded-xl border border-white/10 bg-ink-soft p-4">
                        <p class="text-xs font-bold tracking-widest text-neon uppercase">{{ $concert->genre }}</p>
                        <p class="font-display mt-1 text-2xl leading-tight text-white uppercase">{{ $concert->title }}</p>
                        <p class="mt-2 text-xs text-zinc-400">{{ $concert->start_at->translatedFormat('d M Y • H:i') }} WIB</p>
                        <p class="text-xs text-zinc-500">{{ $concert->venue }}, {{ $concert->city }}</p>
                    </div>

                    <div class="mt-4 space-y-2 text-sm">
                        <template x-for="item in items.filter(i => i.qty > 0)" :key="item.id">
                            <div class="flex items-center justify-between text-zinc-300">
                                <span x-text="item.name + ' × ' + item.qty"></span>
                                <span x-text="format(item.qty * item.price)"></span>
                            </div>
                        </template>
                        <div x-show="totalTickets() === 0" class="text-sm text-zinc-500">Belum ada tiket dipilih.</div>
                    </div>

                    <div class="mt-4 space-y-1.5 border-t border-white/10 pt-4 text-sm">
                        <div class="flex justify-between text-zinc-400">
                            <span>Total tiket</span>
                            <span class="font-semibold text-zinc-200" x-text="totalTickets()"></span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Subtotal</span>
                            <span class="font-semibold text-zinc-200" x-text="format(totalPrice())"></span>
                        </div>
                        <p class="text-xs text-zinc-500">Kode unik pembayaran ditambahkan otomatis pada halaman berikutnya.</p>
                    </div>

                    <div class="mt-5 flex items-end justify-between border-t border-white/10 pt-4">
                        <span class="text-xs font-bold tracking-widest text-zinc-400 uppercase">Total</span>
                        <span class="font-display text-3xl text-neon" x-text="format(totalPrice())"></span>
                    </div>

                    <button type="submit" class="btn-neon mt-5 w-full" :disabled="totalTickets() === 0" :class="totalTickets() === 0 ? 'opacity-40' : ''">
                        Buat Pesanan
                    </button>

                    <input type="hidden" name="concert_id" value="{{ $concert->id }}">
                    @foreach ($categories as $category)
                        <input type="hidden" name="quantities[{{ $category->id }}]" :value="items.find(i => i.id === {{ $category->id }})?.qty ?? 0">
                    @endforeach
                </div>
            </div>
        </form>
    </div>
@endsection

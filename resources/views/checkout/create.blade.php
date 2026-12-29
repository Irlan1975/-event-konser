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
                'available' => $category->isOnSale(),
                'qty' => (int) ($initialQuantities[$category->id] ?? 0),
            ])->values()) }},
            totalTickets() { return this.items.reduce((sum, item) => sum + item.qty, 0); },
            totalPrice() { return this.items.reduce((sum, item) => sum + item.qty * item.price, 0); },
            add(item) {
                if (!item.available || this.totalTickets() >= this.max || item.qty >= item.stock) return;
                item.qty++;
                if (this.voucher) { this.applyVoucher(); }
            },
            remove(item) {
                if (item.qty > 0) item.qty--;
                if (this.voucher) { this.applyVoucher(); }
            },
            format(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); },
            voucherCode: '{{ old('voucher_code', '') }}',
            voucher: null,
            voucherError: '',
            voucherLoading: false,
            async applyVoucher() {
                this.voucherError = '';
                if (!this.voucherCode.trim()) { this.voucherError = 'Masukkan kode voucher.'; return; }
                this.voucherLoading = true;
                try {
                    const response = await fetch('{{ route('vouchers.validate') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({ concert_id: {{ $concert->id }}, quantities: this.items.reduce((acc, item) => { acc[item.id] = item.qty; return acc; }, {}), voucher_code: this.voucherCode })
                    });
                    const data = await response.json();
                    if (!response.ok) { throw new Error(data.message || 'Voucher tidak valid.'); }
                    this.voucher = data;
                    this.voucherCode = data.voucher_code;
                } catch (error) {
                    this.voucher = null;
                    this.voucherError = error.message;
                } finally {
                    this.voucherLoading = false;
                }
            },
            removeVoucher() { this.voucher = null; this.voucherCode = ''; this.voucherError = ''; },
            finalTotal() { return this.voucher ? this.voucher.total : this.totalPrice(); }
         }">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-zinc-500" aria-label="Breadcrumb">
            <a href="{{ route('concerts.show', $concert) }}" class="hover:text-neon">{{ \Illuminate\Support\Str::limit($concert->title, 42) }}</a>
            <span>/</span>
            <span class="text-zinc-300">Checkout</span>
        </nav>

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Langkah Terakhir</p>
                <h1 class="font-display mt-2 text-4xl text-white sm:text-5xl">Checkout</h1>
                <p class="mt-2 text-sm text-zinc-400">Pilih jumlah tiket, lengkapi data pemilik tiket, lalu konfirmasi pesanan.</p>
            </div>
            @if ($concert->isDemo())
                <span class="badge border-amber-400/40 bg-amber-400/10 text-amber-200">Event Demo</span>
            @elseif ($concert->isExternal())
                <span class="badge border-neon/40 bg-neon/10 text-neon">Harga Resmi Promoter</span>
            @endif
        </div>

        <form method="POST" action="{{ route('checkout.store', $concert) }}" class="mt-8 grid gap-6 lg:grid-cols-5">
            @csrf

            <div class="space-y-6 lg:col-span-3">
                {{-- STEP 1 --}}
                <div class="card p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-neon text-xs font-bold text-ink">1</span>
                        <h2 class="text-sm font-bold tracking-widest text-zinc-200 uppercase">Pilih Tiket</h2>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($categories as $category)
                            @php $available = $category->isOnSale(); @endphp
                            <div class="rounded-xl border border-line bg-ink-soft p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-white">{{ $category->name }}</p>
                                        <p class="text-sm text-neon"><x-rupiah :value="$category->price" /></p>
                                        @if ($category->description)
                                            <p class="mt-1 max-w-sm text-xs text-zinc-400">{{ $category->description }}</p>
                                        @endif
                                        <p class="mt-1.5 text-xs text-zinc-500">
                                            @if ($available)
                                                Sisa {{ $category->stock }} tiket
                                            @else
                                                {{ $category->saleStatusLabel() }}
                                            @endif
                                        </p>
                                    </div>

                                    @if ($available)
                                        <div x-data>
                                            <template x-for="(item, index) in items.filter(i => i.id === {{ $category->id }})" :key="item.id">
                                                <div class="flex items-center gap-1 rounded-full border border-line bg-panel p-1">
                                                    <button type="button" @click="remove(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition-colors hover:bg-white/10" aria-label="Kurangi jumlah">−</button>
                                                    <span class="w-8 text-center text-sm font-bold text-white" x-text="item.qty"></span>
                                                    <button type="button" @click="add(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition-colors hover:bg-white/10 disabled:opacity-30"
                                                            :disabled="totalTickets() >= max || item.qty >= item.stock" aria-label="Tambah jumlah">+</button>
                                                </div>
                                            </template>
                                        </div>
                                    @else
                                        <span class="badge border-line bg-white/5 text-zinc-500">Tidak tersedia</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-zinc-400">Belum ada kategori tiket yang dapat dibeli.</p>
                        @endforelse
                    </div>

                    <p class="mt-4 text-xs text-zinc-500">
                        Maksimal <span class="font-semibold text-zinc-300">{{ $maxTickets }}</span> tiket per transaksi.
                        Stok dicek ulang secara aman saat pesanan dibuat.
                    </p>
                </div>

                {{-- STEP 2 --}}
                <div class="card p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-neon text-xs font-bold text-ink">2</span>
                        <h2 class="text-sm font-bold tracking-widest text-zinc-200 uppercase">Data Pemilik Tiket</h2>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="label" for="customer_name">Nama lengkap</label>
                            <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $customer['name']) }}" required class="field" placeholder="Sesuai KTP / identitas">
                            @error('customer_name') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="customer_email">Email</label>
                            <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $customer['email']) }}" required class="field" placeholder="nama@email.com">
                            @error('customer_email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="customer_phone">No. WhatsApp</label>
                            <input id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone', $customer['phone']) }}" required class="field" placeholder="0812xxxxxxx">
                            @error('customer_phone') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-zinc-500">E-ticket akan diterbitkan atas nama ini dan wajib ditunjukkan saat check-in.</p>
                </div>

                {{-- STEP 3 --}}
                <div class="card p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-neon text-xs font-bold text-ink">3</span>
                        <h2 class="text-sm font-bold tracking-widest text-zinc-200 uppercase">Metode Pembayaran</h2>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($paymentMethods as $method)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-ink-soft p-4 transition-colors hover:border-neon/40">
                                <input type="radio" name="payment_method" value="{{ $method->key() }}" required
                                       class="mt-1 h-4 w-4 accent-[#A3E635]" @checked($loop->first)>
                                <div>
                                    <p class="font-semibold text-white">{{ $method->name() }}</p>
                                    <p class="mt-0.5 text-xs text-zinc-400">
                                        @if ($method->requiresProofUpload())
                                            Transfer manual ke rekening NeonTix, lalu unggah bukti pembayaran untuk diverifikasi admin.
                                        @else
                                            Pembayaran online via Midtrans (QRIS, e-wallet, virtual account, kartu). Verifikasi otomatis.
                                        @endif
                                    </p>
                                </div>
                            </label>
                        @empty
                            <p class="text-sm text-zinc-400">Belum ada metode pembayaran yang tersedia.</p>
                        @endforelse
                    </div>
                </div>

                {{-- STEP 4 --}}
                <div class="card p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-neon text-xs font-bold text-ink">4</span>
                        <h2 class="text-sm font-bold tracking-widest text-zinc-200 uppercase">Konfirmasi Pesanan</h2>
                    </div>
                    <div class="mt-5 space-y-2 text-sm">
                        <template x-for="item in items.filter(i => i.qty > 0)" :key="'review-' + item.id">
                            <div class="flex items-center justify-between gap-3 text-zinc-300">
                                <span x-text="item.name + ' × ' + item.qty"></span>
                                <span x-text="format(item.qty * item.price)"></span>
                            </div>
                        </template>
                        <p x-show="totalTickets() === 0" class="text-sm text-zinc-500">Belum ada tiket dipilih.</p>
                    </div>
                    <label class="mt-5 flex items-start gap-3 text-xs leading-relaxed text-zinc-400">
                        <input type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-line bg-ink-soft accent-[#A3E635]">
                        <span>Saya sudah memeriksa kategori, jumlah tiket, dan data pemilik tiket. Saya memahami tiket yang sudah dibeli tidak dapat dikembalikan.</span>
                    </label>
                </div>
            </div>

            {{-- SUMMARY --}}
            <div class="lg:col-span-2">
                <div class="card sticky top-24 p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Ringkasan Pesanan</h2>

                    <div class="mt-4 flex gap-4 rounded-xl border border-line bg-ink-soft p-4">
                        <div class="h-20 w-16 shrink-0 overflow-hidden rounded-lg">
                            <x-poster :concert="$concert" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold tracking-widest text-neon uppercase">{{ $concert->genre }}</p>
                            <p class="font-display mt-1 line-clamp-2 text-base leading-tight text-white">{{ $concert->title }}</p>
                            <p class="mt-2 text-xs text-zinc-400">{{ $concert->start_at->translatedFormat('d M Y • H:i') }} WIB</p>
                            <p class="truncate text-xs text-zinc-500">{{ $concert->venue }}, {{ $concert->city }}</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2 text-sm">
                        <template x-for="item in items.filter(i => i.qty > 0)" :key="'sum-' + item.id">
                            <div class="flex items-center justify-between gap-3 text-zinc-300">
                                <span x-text="item.name + ' × ' + item.qty"></span>
                                <span x-text="format(item.qty * item.price)"></span>
                            </div>
                        </template>
                        <div x-show="totalTickets() === 0" class="text-sm text-zinc-500">Belum ada tiket dipilih.</div>
                    </div>

                    <div class="mt-4 space-y-3 border-t border-line pt-4">
                        <label class="label" for="voucher_code">Kode Voucher</label>
                        <div class="flex gap-2">
                            <input id="voucher_code" type="text" x-model="voucherCode" class="field" placeholder="Masukkan kode" :disabled="voucher !== null">
                            <button type="button" @click="applyVoucher()" class="btn-ghost !px-4 !py-2.5 text-xs" :disabled="voucherLoading || voucher !== null">
                                <span x-show="!voucherLoading">Terapkan</span>
                                <span x-show="voucherLoading">Memeriksa...</span>
                            </button>
                        </div>
                        <button type="button" x-show="voucher !== null" @click="removeVoucher()" class="text-xs font-bold text-rose-400 uppercase">Hapus Voucher</button>
                        <p x-show="voucherError" class="text-xs text-rose-400" x-text="voucherError"></p>
                        <div x-show="voucher !== null" class="rounded-xl border border-neon/30 bg-neon/5 p-3 text-xs text-zinc-200">
                            <p class="font-semibold text-neon" x-text="voucher ? voucher.name : ''"></p>
                            <p class="mt-1" x-text="voucher ? ('Diskon: ' + format(voucher.discount)) : ''"></p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-line pt-4 text-sm">
                        <div class="flex justify-between text-zinc-400">
                            <span>Total tiket</span>
                            <span class="font-semibold text-zinc-200" x-text="totalTickets()"></span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Subtotal</span>
                            <span class="font-semibold text-zinc-200" x-text="format(voucher ? voucher.subtotal : totalPrice())"></span>
                        </div>
                        <div x-show="voucher !== null" class="flex justify-between text-neon">
                            <span>Diskon Voucher</span>
                            <span class="font-semibold" x-text="voucher ? ('-' + format(voucher.discount)) : ''"></span>
                        </div>
                        <p class="text-xs text-zinc-500">Kode unik pembayaran ditambahkan otomatis pada halaman berikutnya.</p>
                    </div>

                    <div class="mt-5 flex items-end justify-between border-t border-line pt-4">
                        <span class="text-xs font-bold tracking-widest text-zinc-400 uppercase">Total</span>
                        <span class="font-display text-3xl text-neon" x-text="format(finalTotal())"></span>
                    </div>

                    <button type="submit" class="btn-neon mt-5 w-full" :disabled="totalTickets() === 0" :class="totalTickets() === 0 ? 'opacity-40' : ''">
                        Buat Pesanan
                    </button>

                    <p class="mt-3 text-center text-xs leading-relaxed text-zinc-500">
                        Pesanan akan berstatus menunggu pembayaran. Instruksi transfer muncul di halaman berikutnya.
                    </p>

                    <input type="hidden" name="concert_id" value="{{ $concert->id }}">
                    <input type="hidden" name="voucher_code" :value="voucher ? voucher.voucher_code : voucherCode">
                    @foreach ($categories as $category)
                        <input type="hidden" name="quantities[{{ $category->id }}]" :value="items.find(i => i.id === {{ $category->id }})?.qty ?? 0">
                    @endforeach
                </div>
            </div>
        </form>
    </div>
@endsection

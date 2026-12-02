<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Concert;
use App\Models\Order;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin NeonTix',
            'email' => 'admin@example.com',
            'phone' => '081200001111',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $buyer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'pembeli@example.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => User::ROLE_BUYER,
        ]);

        $sari = User::create([
            'name' => 'Sari Wulandari',
            'email' => 'sari@example.com',
            'phone' => '081298765432',
            'password' => Hash::make('password'),
            'role' => User::ROLE_BUYER,
        ]);

        $dewi = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081377788899',
            'password' => Hash::make('password'),
            'role' => User::ROLE_BUYER,
        ]);

        $concerts = [
            [
                'title' => 'Neon Night Fest 2026',
                'genre' => 'EDM / Pop',
                'description' => "Satu malam penuh energi dengan panggung neon, laser, dan bass yang mengguncang. Neon Night Fest menghadirkan deretan penampil terbaik dari Indonesia dan Asia Tenggara.\n\nGerbang dibuka pukul 17.00 WIB. Bawa jaket, ajak temanmu, dan siapkan suaramu untuk sing along sepanjang malam.",
                'venue' => 'Istora Senayan',
                'address' => 'Jl. Pintu Satu Senayan, Gelora, Jakarta Pusat 10270',
                'city' => 'Jakarta',
                'map_url' => 'https://maps.google.com/?q=Istora+Senayan+Jakarta',
                'start_at' => now()->addDays(20)->setTime(19, 0),
                'end_at' => now()->addDays(20)->setTime(23, 30),
                'poster' => 'posters/neon-night-fest.jpg',
                'terms' => "1. Satu tiket berlaku untuk satu orang dan hanya dapat dipindai satu kali.\n2. Tiket yang sudah dibeli tidak dapat dikembalikan.\n3. Pengunjung wajib membawa identitas sesuai nama pada e-ticket.\n4. Dilarang membawa minuman beralkohol, senjata, dan barang berbahaya.\n5. Anak di bawah 15 tahun wajib didampingi orang tua.",
                'rundown' => [
                    ['time' => '17:00', 'activity' => 'Gerbang dibuka & registrasi'],
                    ['time' => '18:30', 'activity' => 'Opening act: Aurora Sky'],
                    ['time' => '19:45', 'activity' => 'Bassline Republic'],
                    ['time' => '21:00', 'activity' => 'DJ Kavira — Neon Set'],
                    ['time' => '22:30', 'activity' => 'Grand finale & fireworks'],
                ],
                'faqs' => [
                    ['question' => 'Apakah tiket bisa dipindah tangankan?', 'answer' => 'Tiket tidak dapat dipindah tangankan. Nama pada e-ticket harus sama dengan identitas yang dibawa.'],
                    ['question' => 'Berapa batas pembelian tiket?', 'answer' => 'Maksimal 5 tiket per transaksi untuk semua kategori.'],
                    ['question' => 'Apakah tersedia tiket di lokasi?', 'answer' => 'Tiket hanya dijual online. Tidak ada penjualan di pintu masuk.'],
                ],
                'artists' => [
                    ['name' => 'Aurora Sky', 'offset' => 0],
                    ['name' => 'Bassline Republic', 'offset' => 90],
                    ['name' => 'DJ Kavira', 'offset' => 180],
                ],
                'categories' => [
                    ['name' => 'Early Bird', 'price' => 350000, 'stock' => 60, 'description' => 'Akses festival area. Harga terbatas.'],
                    ['name' => 'Regular', 'price' => 550000, 'stock' => 180, 'description' => 'Akses festival area + free poster.'],
                    ['name' => 'VIP', 'price' => 1200000, 'stock' => 40, 'description' => 'Front row area, fast lane masuk, free merchandise, dan lounge.'],
                ],
            ],
            [
                'title' => 'Senja Akustik: Suara Kota',
                'genre' => 'Akustik / Indie',
                'description' => "Malam yang tenang dengan gitar akustik dan vokal yang jujur. Senja Akustik membawa lagu-lagu tentang kota, rindu, dan perjalanan pulang.\n\nKonser ini duduk santai dengan kapasitas terbatas, cocok untuk menikmati musik tanpa hiruk pikuk.",
                'venue' => 'Bossanova Ballroom',
                'address' => 'Jl. Pasir Kaliki No. 24, Bandung 40181',
                'city' => 'Bandung',
                'map_url' => 'https://maps.google.com/?q=Bossanova+Ballroom+Bandung',
                'start_at' => now()->addDays(48)->setTime(18, 30),
                'end_at' => now()->addDays(48)->setTime(22, 0),
                'poster' => 'posters/senja-akustik.jpg',
                'terms' => "1. Tiket tidak dapat dikembalikan.\n2. Satu QR code untuk satu orang.\n3. Dilarang merekam konser secara komersial.\n4. Datang minimal 30 menit sebelum acara dimulai.",
                'rundown' => [
                    ['time' => '17:30', 'activity' => 'Gerbang dibuka'],
                    ['time' => '18:30', 'activity' => 'Pembuka: Puisi & Gitar'],
                    ['time' => '19:00', 'activity' => 'Rania Putri'],
                    ['time' => '20:00', 'activity' => 'Hujan di Kota — full set'],
                    ['time' => '21:30', 'activity' => 'Penutup & meet and greet'],
                ],
                'faqs' => [
                    ['question' => 'Apakah tempat duduk bernomor?', 'answer' => 'Tidak. Tiket Festival dan VIP memiliki area berbeda, kursi dalam area tersebut bebas dipilih.'],
                    ['question' => 'Bolehkah membawa kamera?', 'answer' => 'Kamera tanpa lensa lepas diperbolehkan. Tripod dan lensa profesional tidak diperbolehkan.'],
                ],
                'artists' => [
                    ['name' => 'Rania Putri', 'offset' => 30],
                    ['name' => 'Hujan di Kota', 'offset' => 90],
                ],
                'categories' => [
                    ['name' => 'Festival', 'price' => 200000, 'stock' => 120, 'description' => 'Akses area festival berdiri.'],
                    ['name' => 'VIP', 'price' => 450000, 'stock' => 40, 'description' => 'Area duduk depan panggung + free drink.'],
                ],
            ],
            [
                'title' => 'Metal Forge: Inferno Night',
                'genre' => 'Metal',
                'description' => "Riff berat, double pedal, dan moshpit yang membara. Metal Forge kembali dengan line-up brutal dari tiga kota.\n\nEvent 18+ dengan area standing. Gunakan pakaian nyaman dan sepatu tertutup.",
                'venue' => 'Jatim Expo Convention Hall',
                'address' => 'Jl. A. Yani No. 99, Surabaya 60243',
                'city' => 'Surabaya',
                'map_url' => 'https://maps.google.com/?q=Jatim+Expo+Surabaya',
                'start_at' => now()->addDays(68)->setTime(20, 0),
                'end_at' => now()->addDays(69)->setTime(0, 0),
                'poster' => 'posters/metal-forge.jpg',
                'terms' => "1. Event khusus 18 tahun ke atas. Identitas akan dicek di pintu.\n2. Tiket tidak dapat dikembalikan.\n3. Dilarang membawa benda tajam dan minuman dari luar.\n4. Pengunjung bertanggung jawab atas keamanan barang bawaan.",
                'rundown' => [
                    ['time' => '19:00', 'activity' => 'Gerbang dibuka'],
                    ['time' => '20:00', 'activity' => 'Hollow Earth'],
                    ['time' => '21:00', 'activity' => 'Blackforge'],
                    ['time' => '22:15', 'activity' => 'Inferno'."'".'s Wrath'],
                    ['time' => '23:30', 'activity' => 'Encore & penutup'],
                ],
                'faqs' => [
                    ['question' => 'Apakah ada area duduk?', 'answer' => 'Tidak. Seluruh area konser berdiri, kecuali area premium yang menyediakan tribun terbatas.'],
                    ['question' => 'Bagaimana parkir di lokasi?', 'answer' => 'Tersedia parkir motor dan mobil di area Jatim Expo dengan tarif flat.'],
                ],
                'artists' => [
                    ['name' => 'Hollow Earth', 'offset' => 0],
                    ['name' => 'Blackforge', 'offset' => 60],
                    ['name' => 'Inferno'."'".'s Wrath', 'offset' => 135],
                ],
                'categories' => [
                    ['name' => 'Regular', 'price' => 300000, 'stock' => 250, 'description' => 'Akses standing area.'],
                    ['name' => 'Premium', 'price' => 600000, 'stock' => 60, 'description' => 'Tribun terbatas + free t-shirt resmi.'],
                ],
            ],
        ];

        foreach ($concerts as $data) {
            $artists = $data['artists'];
            $categories = $data['categories'];
            unset($data['artists'], $data['categories']);

            $slug = Concert::generateSlug($data['title']);
            $start = $data['start_at'];

            $concert = Concert::create([
                ...$data,
                'slug' => $slug,
                'status' => Concert::STATUS_PUBLISHED,
            ]);

            foreach ($artists as $artist) {
                Artist::create([
                    'concert_id' => $concert->id,
                    'name' => $artist['name'],
                    'perform_at' => $start->copy()->addMinutes($artist['offset']),
                ]);
            }

            foreach ($categories as $category) {
                TicketCategory::create([
                    'concert_id' => $concert->id,
                    'name' => $category['name'],
                    'price' => $category['price'],
                    'stock' => $category['stock'],
                    'description' => $category['description'],
                    'sale_start' => now()->subDays(3),
                    'sale_end' => $start->copy()->subDay(),
                ]);
            }
        }

        $neonNight = Concert::where('slug', 'neon-night-fest-2026')->firstOrFail();
        $senja = Concert::where('slug', 'senja-akustik-suara-kota')->firstOrFail();
        $metal = Concert::where('slug', 'metal-forge-inferno-night')->firstOrFail();

        $this->createDemoProof();

        $orders = app(OrderService::class);

        // Pesanan lunas dengan e-ticket terbit.
        $paid = $orders->create($buyer, $neonNight, [
            $neonNight->ticketCategories()->where('name', 'Regular')->value('id') => 2,
        ], [
            'name' => 'Budi Santoso',
            'email' => 'pembeli@example.com',
            'phone' => '081234567890',
        ]);
        $paid->update(['status' => Order::STATUS_WAITING, 'payment_proof' => 'payment-proofs/demo-proof.svg']);
        $orders->approve($paid);
        $paid->update(['paid_at' => now()->subDays(2)]);
        $paid->tickets()->first()?->update(['checked_in_at' => now()->subHour()]);

        // Pesanan menunggu verifikasi admin.
        $waiting = $orders->create($sari, $senja, [
            $senja->ticketCategories()->where('name', 'VIP')->value('id') => 1,
        ], [
            'name' => 'Sari Wulandari',
            'email' => 'sari@example.com',
            'phone' => '081298765432',
        ]);
        $waiting->update(['status' => Order::STATUS_WAITING, 'payment_proof' => 'payment-proofs/demo-proof.svg']);

        // Pesanan menunggu pembayaran.
        $orders->create($dewi, $metal, [
            $metal->ticketCategories()->where('name', 'Regular')->value('id') => 2,
        ], [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081377788899',
        ]);

        $this->command?->info('Seeder selesai: admin@example.com / password (admin), pembeli@example.com / password (pembeli).');
    }

    private function createDemoProof(): void
    {
        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="720" height="960" viewBox="0 0 720 960">
  <rect width="720" height="960" fill="#f8fafc"/>
  <rect x="40" y="40" width="640" height="880" rx="24" fill="#ffffff" stroke="#cbd5e1" stroke-width="2"/>
  <text x="80" y="140" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#0f172a">BUKTI TRANSFER DEMO</text>
  <text x="80" y="180" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Dokumen contoh untuk data seeder NeonTix</text>
  <line x1="80" y1="210" x2="640" y2="210" stroke="#e2e8f0" stroke-width="2"/>
  <text x="80" y="270" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Bank Tujuan</text>
  <text x="80" y="300" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#0f172a">BCA 8830 1122 4455</text>
  <text x="80" y="360" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Penerima</text>
  <text x="80" y="390" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#0f172a">PT NeonTix Indonesia</text>
  <text x="80" y="450" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Nominal</text>
  <text x="80" y="480" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#16a34a">Rp 1.100.542</text>
  <text x="80" y="540" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Berita</text>
  <text x="80" y="570" font-family="Arial, sans-serif" font-size="20" fill="#0f172a">TIX-DEMO-NEONTIX</text>
  <rect x="80" y="650" width="560" height="180" rx="16" fill="#ecfdf5" stroke="#86efac"/>
  <text x="110" y="710" font-family="Arial, sans-serif" font-size="18" fill="#166534">Transaksi Berhasil</text>
  <text x="110" y="745" font-family="Arial, sans-serif" font-size="14" fill="#15803d">Simulasi pembayaran untuk keperluan demo aplikasi.</text>
  <text x="110" y="785" font-family="Arial, sans-serif" font-size="14" fill="#15803d">Bukan bukti transaksi yang sah.</text>
</svg>
SVG;

        Storage::disk('public')->put('payment-proofs/demo-proof.svg', $svg);
    }
}

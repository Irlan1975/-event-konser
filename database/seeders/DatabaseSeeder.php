<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Concert;
use App\Models\Order;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\ManualTransferGateway;
use App\Services\OrderService;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin NeonTix',
                'phone' => '081200001111',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ],
        );

        $buyer = User::updateOrCreate(
            ['email' => 'pembeli@example.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BUYER,
            ],
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@example.com'],
            [
                'name' => 'Sari Wulandari',
                'phone' => '081298765432',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BUYER,
            ],
        );

        $dewi = User::updateOrCreate(
            ['email' => 'dewi@example.com'],
            [
                'name' => 'Dewi Lestari',
                'phone' => '081377788899',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BUYER,
            ],
        );

        foreach ($this->verifiedConcerts() as $data) {
            $this->seedConcert($data, external: true);
        }

        foreach ($this->demoConcerts() as $data) {
            $this->seedConcert($data, external: false);
        }

        $neonNight = Concert::where('slug', 'neon-night-fest-2026')->firstOrFail();
        $senja = Concert::where('slug', 'senja-akustik-suara-kota')->firstOrFail();
        $metal = Concert::where('slug', 'metal-forge-inferno-night')->firstOrFail();

        $this->createDemoProof();

        if (Order::count() > 0) {
            $this->command?->info('Seeder selesai: data konser diperbarui, pesanan contoh sudah ada.');

            return;
        }

        $orders = app(OrderService::class);

        // Pesanan lunas dengan e-ticket terbit (event DEMO).
        $paid = $orders->create($buyer, $neonNight, [
            $neonNight->ticketCategories()->where('name', 'Regular')->value('id') => 2,
        ], [
            'name' => 'Budi Santoso',
            'email' => 'pembeli@example.com',
            'phone' => '081234567890',
        ], new ManualTransferGateway());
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
        ], new ManualTransferGateway());
        $waiting->update(['status' => Order::STATUS_WAITING, 'payment_proof' => 'payment-proofs/demo-proof.svg']);

        // Pesanan menunggu pembayaran.
        $orders->create($dewi, $metal, [
            $metal->ticketCategories()->where('name', 'Regular')->value('id') => 2,
        ], [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081377788899',
        ], new ManualTransferGateway());

        $this->command?->info('Seeder selesai: admin@example.com / password (admin), pembeli@example.com / password (pembeli).');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedConcert(array $data, bool $external): void
    {
        $artists = $data['artists'];
        $categories = $data['categories'];
        unset($data['artists'], $data['categories']);

        $title = $data['title'];
        unset($data['title']);

        $slug = Str::slug($title) ?: 'konser';
        $start = $data['start_at'];
        $isPast = $start->isPast();

        $existing = Concert::where('slug', $slug)->first();

        if ($existing) {
            $update = $data;
            unset($update['start_at'], $update['end_at']);

            $existing->update([
                ...$update,
                'is_demo' => ! $external,
            ]);

            $hasStock = $existing->ticketCategories()->where('stock', '>', 0)->exists();

            if (! $hasStock) {
                foreach ($categories as $category) {
                    TicketCategory::updateOrCreate(
                        ['concert_id' => $existing->id, 'name' => $category['name']],
                        $this->categoryAttributes($category, $start, $isPast),
                    );
                }
            }

            return;
        }

        $concert = Concert::create([
            'title' => $title,
            'slug' => Concert::generateSlug($title),
            ...$data,
            'status' => Concert::STATUS_PUBLISHED,
            'is_demo' => ! $external,
        ]);

        foreach ($artists as $index => $artist) {
            Artist::create([
                'concert_id' => $concert->id,
                'name' => $artist['name'],
                'perform_at' => $start->copy()->addMinutes((int) ($artist['offset'] ?? 0)),
            ]);
        }

        foreach ($categories as $category) {
            TicketCategory::create([
                'concert_id' => $concert->id,
                'name' => $category['name'],
                ...$this->categoryAttributes($category, $start, $isPast),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $category
     * @return array<string, mixed>
     */
    private function categoryAttributes(array $category, CarbonInterface $start, bool $isPast): array
    {
        return [
            'price' => $category['price'],
            'stock' => $isPast ? 0 : (int) ($category['stock'] ?? 50),
            'sale_start' => $isPast ? null : now()->subDays(3),
            'sale_end' => $isPast ? null : $start->copy()->subDay(),
            'description' => $category['description'] ?? null,
        ];
    }

    /**
     * Event nyata di Indonesia setelah 27 Desember 2026.
     * Tanggal, venue, kategori, harga, dan tautan mengikuti sumber resmi promoter.
     *
     * @return array<int, array<string, mixed>>
     */
    private function verifiedConcerts(): array
    {
        return [
            [
                'title' => 'N.Flying 2027 LIVE &CON5 : into REM IN SURABAYA',
                'genre' => 'K-Rock',
                'description' => "N.Flying membawa tur 2027 LIVE '&CON5 : into REM' ke Surabaya. Konser berlangsung Jumat, 8 Januari 2027 pukul 19.00 WIB di Jawa Pos Arena.\n\nTiket resmi dijual melalui nflyingsurabaya2027.com dengan enam kategori: COCKPIT, CLOUD 9, RUNWAY SOUND CHECK, RUNWAY HI TOUCH, SKYLINE, dan HORIZON. Harga yang tertera adalah harga resmi sebelum pajak dan biaya platform.",
                'venue' => 'Jawa Pos Arena',
                'address' => 'Jawa Pos Arena, Surabaya, Jawa Timur',
                'city' => 'Surabaya',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Jawa+Pos+Arena+Surabaya',
                'official_url' => 'https://nflyingsurabaya2027.com/',
                'official_source' => 'FNC Entertainment',
                'poster' => 'posters/nflying-surabaya-2027.jpg',
                'start_at' => Carbon::parse('2027-01-08 19:00:00'),
                'end_at' => Carbon::parse('2027-01-08 22:00:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi FNC Entertainment di nflyingsurabaya2027.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui kanal resmi promoter.',
                'faqs' => [
                    ['question' => 'Di mana tiket resmi dijual?', 'answer' => 'Tiket resmi N.Flying in Surabaya 2027 dijual melalui nflyingsurabaya2027.com.'],
                    ['question' => 'Apakah tiket bisa dibeli di NeonTix?', 'answer' => 'Bisa. NeonTix menyediakan pemesanan tiket dengan harga acuan resmi promoter. Kanal tiket resmi tetap tersedia lewat tautan di halaman event.'],
                ],
                'artists' => [['name' => 'N.Flying', 'offset' => 0]],
                'categories' => [
                    ['name' => 'HORIZON', 'price' => 1200000],
                    ['name' => 'SKYLINE', 'price' => 1900000],
                    ['name' => 'RUNWAY SOUND CHECK', 'price' => 2800000],
                    ['name' => 'RUNWAY HI TOUCH', 'price' => 2800000],
                    ['name' => 'CLOUD 9', 'price' => 3200000],
                    ['name' => 'COCKPIT', 'price' => 3200000],
                ],
            ],
            [
                'title' => 'BIGBANG 2026-2027 WORLD TOUR <XX : COSMOS> IN JAKARTA',
                'genre' => 'K-Pop',
                'description' => "BIGBANG kembali ke panggung dunia dalam BIGBANG 2026-2027 WORLD TOUR <XX : COSMOS>. G-DRAGON, TAEYANG, dan DAESUNG dijadwalkan tampil di Jakarta International Stadium pada 16 dan 17 Januari 2027.\n\nTiket resmi dijual melalui bigbanginjakarta.com (Loket). Harga yang tertera adalah harga resmi sebelum pajak pemerintah 10% dan biaya platform 6%.",
                'venue' => 'Jakarta International Stadium',
                'address' => 'Jakarta International Stadium, Tanjung Priok, Jakarta Utara',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Jakarta+International+Stadium',
                'official_url' => 'https://bigbanginjakarta.com/',
                'official_source' => 'PK Entertainment & AEG Presents Asia',
                'poster' => 'posters/bigbang-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-01-16 19:00:00'),
                'end_at' => Carbon::parse('2027-01-16 23:00:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi PK Entertainment, AEG Presents Asia, dan Sound Rhythm di bigbanginjakarta.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui Loket.com.',
                'faqs' => [
                    ['question' => 'Kapan jadwal konser BIGBANG di Jakarta?', 'answer' => 'Konser berlangsung 16 dan 17 Januari 2027 di Jakarta International Stadium.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui bigbanginjakarta.com yang terhubung ke Loket.com.'],
                ],
                'artists' => [
                    ['name' => 'BIGBANG', 'offset' => 0],
                    ['name' => 'G-DRAGON', 'offset' => 0],
                    ['name' => 'TAEYANG', 'offset' => 0],
                    ['name' => 'DAESUNG', 'offset' => 0],
                ],
                'categories' => [
                    ['name' => 'CAT 7 A & B', 'price' => 1550000],
                    ['name' => 'CAT 6 A & B', 'price' => 1850000],
                    ['name' => 'CAT 5 A & B', 'price' => 2250000],
                    ['name' => 'CAT 4', 'price' => 2550000],
                    ['name' => 'CAT 3', 'price' => 2850000],
                    ['name' => 'CAT 2', 'price' => 3750000],
                    ['name' => 'CAT 1 A & B', 'price' => 4750000],
                    ['name' => 'GOLD VIP', 'price' => 5500000],
                    ['name' => 'DIAMOND VIP', 'price' => 6000000],
                    ['name' => 'ULTIMATE VIP', 'price' => 6500000],
                ],
            ],
            [
                'title' => 'Westlife: 25 Years of Hits - The Anniversary World Tour 2027',
                'genre' => 'Pop',
                'description' => "Westlife merayakan 25 tahun berkarya lewat 25 Years of Hits - The Anniversary World Tour 2027. Konser stadion ini berlangsung Sabtu, 23 Januari 2027 pukul 19.00 WIB di Stadion Utama Gelora Bung Karno (SUGBK), Jakarta.\n\nTiket resmi dijual melalui WestlifeStadiumShowJKT.com. Harga yang tertera belum termasuk pajak pemerintah dan biaya layanan tiket.",
                'venue' => 'Stadion Utama Gelora Bung Karno (SUGBK)',
                'address' => 'Gelora Bung Karno, Senayan, Jakarta Pusat',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Stadion+Utama+Gelora+Bung+Karno',
                'official_url' => 'https://westlifestadiumshowjkt.com/',
                'official_source' => 'Folagopro, Sound Rhythm & IRSX',
                'poster' => 'posters/westlife-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-01-23 19:00:00'),
                'end_at' => Carbon::parse('2027-01-23 22:30:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi promoter di WestlifeStadiumShowJKT.com. Seluruh kategori adalah tempat duduk bernomor.',
                'faqs' => [
                    ['question' => 'Apakah konser Westlife di Jakarta sudah sold out?', 'answer' => 'Promotor sempat mengumumkan sold out dan kemudian membuka alokasi tiket tambahan terbatas. Cek ketersediaan terbaru di WestlifeStadiumShowJKT.com.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui WestlifeStadiumShowJKT.com. Tiket juga dapat dipesan di NeonTix dengan harga acuan resmi.'],
                ],
                'artists' => [['name' => 'Westlife', 'offset' => 0]],
                'categories' => [
                    ['name' => 'CAT 6 A & B', 'price' => 850000],
                    ['name' => 'CAT 5 A & B', 'price' => 1250000],
                    ['name' => 'CAT 4 A & B', 'price' => 1450000],
                    ['name' => 'CAT 3 A & B', 'price' => 1850000],
                    ['name' => 'CAT 2 A & B', 'price' => 2250000],
                    ['name' => 'CAT 1 A & B', 'price' => 2500000],
                    ['name' => 'VIP Package', 'price' => 2750000, 'description' => 'Kursi VIP eksklusif, hadiah spesial, akses jalur merchandise khusus, photocard eksklusif, VIP laminate, dan lanyard.'],
                ],
            ],
            [
                'title' => "ENHYPEN WORLD TOUR 'BLOOD SAGA' IN JAKARTA",
                'genre' => 'K-Pop',
                'description' => "ENHYPEN WORLD TOUR 'BLOOD SAGA' IN JAKARTA berlangsung Sabtu, 23 Januari 2027 pukul 19.00 WIB di Jakarta International Stadium (JIS).\n\nTiket resmi dijual melalui enhypeninjakarta.com (Loket). Harga yang tertera belum termasuk pajak pemerintah 10% dan biaya platform 6%.",
                'venue' => 'Jakarta International Stadium (JIS)',
                'address' => 'Jakarta International Stadium, Tanjung Priok, Jakarta Utara',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Jakarta+International+Stadium',
                'official_url' => 'https://enhypeninjakarta.com/',
                'official_source' => 'PK Entertainment',
                'poster' => 'posters/enhypen-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-01-23 19:00:00'),
                'end_at' => Carbon::parse('2027-01-23 22:30:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi PK Entertainment di enhypeninjakarta.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui Loket.com.',
                'faqs' => [
                    ['question' => 'Apa saja kategori tiket ENHYPEN di Jakarta?', 'answer' => 'VIP A & B (standing), CAT 1 sampai CAT 7 (numbered seating). VIP mencakup akses soundcheck, VIP gift, dan laminate eksklusif.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui enhypeninjakarta.com yang terhubung ke Loket.com.'],
                ],
                'artists' => [['name' => 'ENHYPEN', 'offset' => 0]],
                'categories' => [
                    ['name' => 'CAT 7 A & B', 'price' => 1450000],
                    ['name' => 'CAT 6 A & B', 'price' => 1850000],
                    ['name' => 'CAT 5', 'price' => 2250000],
                    ['name' => 'CAT 4', 'price' => 2750000],
                    ['name' => 'CAT 3', 'price' => 2950000],
                    ['name' => 'CAT 2 A, B & C', 'price' => 3250000],
                    ['name' => 'CAT 1', 'price' => 3450000],
                    ['name' => 'VIP A & B (Standing)', 'price' => 3650000, 'description' => 'Standing, akses soundcheck, special VIP gift, exclusive VIP laminate dan lanyard.'],
                ],
            ],
            [
                'title' => 'Maroon 5 Asia 2027 - Jakarta',
                'genre' => 'Pop Rock',
                'description' => "Maroon 5 Live in Jakarta kembali hadir dalam rangkaian Maroon 5 Asia 2027. Konser berlangsung Jumat, 5 Februari 2027 di Indonesia Arena, Gelora Bung Karno (GBK), Jakarta.\n\nTiket resmi dijual melalui maroon5jakarta2027.com dan Tiket.com. Harga belum termasuk pajak pemerintah 10%, biaya platform 6%, dan biaya administrasi.",
                'venue' => 'Indonesia Arena, Gelora Bung Karno',
                'address' => 'Indonesia Arena, Kompleks Gelora Bung Karno, Senayan, Jakarta Pusat',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Indonesia+Arena+GBK',
                'official_url' => 'https://maroon5jakarta2027.com/',
                'official_source' => 'TEM Presents & Live Nation',
                'poster' => 'posters/maroon5-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-02-05 19:30:00'),
                'end_at' => Carbon::parse('2027-02-05 22:30:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi TEM Presents dan Live Nation di maroon5jakarta2027.com. Venue diperbarui ke Indonesia Arena, GBK, Jakarta.',
                'faqs' => [
                    ['question' => 'Di mana lokasi konser Maroon 5 di Jakarta?', 'answer' => 'Konser berlangsung di Indonesia Arena, Gelora Bung Karno (GBK), Jakarta pada 5 Februari 2027.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui maroon5jakarta2027.com dan Tiket.com.'],
                ],
                'artists' => [['name' => 'Maroon 5', 'offset' => 0]],
                'categories' => [
                    ['name' => 'CAT 7', 'price' => 1250000],
                    ['name' => 'CAT 6', 'price' => 1450000],
                    ['name' => 'CAT 5', 'price' => 1850000],
                    ['name' => 'CAT 4', 'price' => 2050000],
                    ['name' => 'CAT 3', 'price' => 2250000],
                    ['name' => 'CAT 2', 'price' => 2550000],
                    ['name' => 'Festival (Standing)', 'price' => 2750000],
                    ['name' => 'CAT 1', 'price' => 3500000],
                    ['name' => 'Early Entry Package', 'price' => 4900000, 'description' => 'Satu tiket festival, commemorative VIP laminate, exclusive VIP gift, dan akses masuk hall lebih awal.'],
                ],
            ],
            [
                'title' => 'TOMORROW X TOGETHER WORLD TOUR <STEAL THE WIND> IN JAKARTA',
                'genre' => 'K-Pop',
                'description' => "TOMORROW X TOGETHER (TXT) membawa tur dunia <STEAL THE WIND> ke Jakarta. Konser berlangsung Sabtu, 20 Maret 2027 pukul 19.00 WIB di Beach City International Stadium (BCIS), Jakarta.\n\nTiket resmi dijual melalui Tiket.com. Harga yang tertera belum termasuk pajak dan biaya layanan tambahan.",
                'venue' => 'Beach City International Stadium (BCIS)',
                'address' => 'Beach City International Stadium, Ancol, Jakarta Utara',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Beach+City+International+Stadium+Ancol',
                'official_url' => 'https://www.tiket.com/en-us/to-do/txt-jakarta',
                'official_source' => 'iME Indonesia / Tiket.com',
                'poster' => 'posters/txt-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-03-20 19:00:00'),
                'end_at' => Carbon::parse('2027-03-20 22:30:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi iME Indonesia dan halaman Tiket.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui Tiket.com.',
                'faqs' => [
                    ['question' => 'Di mana konser TXT di Jakarta digelar?', 'answer' => 'Konser berlangsung di Beach City International Stadium (BCIS), Jakarta, pada 20 Maret 2027.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui Tiket.com.'],
                ],
                'artists' => [['name' => 'TOMORROW X TOGETHER (TXT)', 'offset' => 0]],
                'categories' => [
                    ['name' => 'CAT 4 (Seating)', 'price' => 2000000],
                    ['name' => 'CAT 2 (Seating)', 'price' => 2600000],
                    ['name' => 'CAT 3 (Seating)', 'price' => 2800000],
                    ['name' => 'CAT 1 (Seating)', 'price' => 3000000],
                    ['name' => 'VIP Standing', 'price' => 3500000],
                    ['name' => 'VVIP (Seating)', 'price' => 3750000],
                ],
            ],
            [
                'title' => 'TOTO 50th Anniversary Tour 2027 - Jakarta',
                'genre' => 'Rock',
                'description' => "Band rock legendaris TOTO merayakan 50 tahun berkarya dalam TOTO 50th Anniversary Tour 2027. Konser berlangsung Jumat, 2 April 2027 di Beach City International Stadium, Ancol, Jakarta.\n\nTiket resmi dijual melalui totojkt.com dan Loket.com. Harga belum termasuk pajak dan biaya administrasi.",
                'venue' => 'Beach City International Stadium',
                'address' => 'Beach City International Stadium, Ancol, Jakarta Utara',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Beach+City+International+Stadium+Ancol',
                'official_url' => 'https://totojkt.com/',
                'official_source' => 'Color Asia Live',
                'poster' => 'posters/toto-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-04-02 20:00:00'),
                'end_at' => Carbon::parse('2027-04-02 23:00:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi Color Asia Live di totojkt.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui totojkt.com dan Loket.com.',
                'faqs' => [
                    ['question' => 'Berapa kategori tiket TOTO di Jakarta?', 'answer' => 'Tersedia tujuh kategori: Festival, Bronze, Silver, Gold, Platinum, Diamond VIP, dan Super VVIP.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui totojkt.com dan Loket.com.'],
                ],
                'artists' => [['name' => 'TOTO', 'offset' => 0]],
                'categories' => [
                    ['name' => 'Festival', 'price' => 950000],
                    ['name' => 'Bronze', 'price' => 1250000],
                    ['name' => 'Silver', 'price' => 1450000],
                    ['name' => 'Gold', 'price' => 2100000],
                    ['name' => 'Platinum', 'price' => 2450000],
                    ['name' => 'Diamond VIP', 'price' => 2950000],
                    ['name' => 'Super VVIP', 'price' => 4500000, 'description' => 'Area paling depan panggung, termasuk snack dan minuman.'],
                ],
            ],
            [
                'title' => 'The Script: Man in the Arena Tour 2027 - Jakarta',
                'genre' => 'Pop Rock',
                'description' => "The Script membawa Man in the Arena Tour 2027 ke Indonesia Arena, Gelora Bung Karno (GBK), Jakarta pada Sabtu, 3 April 2027, dengan tamu spesial The Calling.\n\nTiket resmi dijual melalui thescriptjkt.com dan TipTip.id. Harga yang tertera adalah harga general sale sebelum pajak, biaya administrasi, dan biaya platform.",
                'venue' => 'Indonesia Arena, Gelora Bung Karno',
                'address' => 'Indonesia Arena, Kompleks Gelora Bung Karno, Senayan, Jakarta Pusat',
                'city' => 'Jakarta',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Indonesia+Arena+GBK',
                'official_url' => 'https://thescriptjkt.com/',
                'official_source' => 'Color Asia Live',
                'poster' => 'posters/thescript-jakarta-2027.jpg',
                'start_at' => Carbon::parse('2027-04-03 19:15:00'),
                'end_at' => Carbon::parse('2027-04-03 22:30:00'),
                'terms' => 'Informasi event, jadwal, dan harga mengacu pada pengumuman resmi Color Asia Live di thescriptjkt.com. Tiket dapat dipesan di NeonTix dengan harga acuan resmi, atau melalui TipTip.id dan thescriptjkt.com.',
                'faqs' => [
                    ['question' => 'Siapa tamu spesial konser The Script di Jakarta?', 'answer' => 'The Calling tampil sebagai very special guest.'],
                    ['question' => 'Di mana tiket resmi dibeli?', 'answer' => 'Tiket resmi dijual melalui TipTip.id dan thescriptjkt.com.'],
                ],
                'artists' => [
                    ['name' => 'The Script', 'offset' => 0],
                    ['name' => 'The Calling', 'offset' => -30],
                ],
                'categories' => [
                    ['name' => 'Red (Restricted View)', 'price' => 750000],
                    ['name' => 'Festival', 'price' => 950000],
                    ['name' => 'Bronze', 'price' => 1050000],
                    ['name' => 'Silver', 'price' => 1250000],
                    ['name' => 'Golden Festival', 'price' => 1300000],
                    ['name' => 'Gold', 'price' => 1650000],
                    ['name' => 'Golden Festival Priority', 'price' => 1850000],
                    ['name' => 'Platinum', 'price' => 2100000],
                    ['name' => 'Diamond VIP', 'price' => 2950000, 'description' => 'Numbered seating terdekat panggung, termasuk snack dan minuman.'],
                ],
            ],
        ];
    }

    /**
     * Event fiktif yang diberi label DEMO untuk menguji alur pemesanan NeonTix.
     *
     * @return array<int, array<string, mixed>>
     */
    private function demoConcerts(): array
    {
        return [
            [
                'title' => 'Neon Night Fest 2026',
                'genre' => 'EDM / Pop',
                'description' => "EVENT DEMONSTRASI - bukan event nyata. Data ini dipakai untuk menguji alur pemesanan NeonTix.\n\nSatu malam penuh energi dengan panggung neon, laser, dan bass yang mengguncang. Neon Night Fest menghadirkan deretan penampil fiktif untuk kebutuhan demo aplikasi.\n\nGerbang dibuka pukul 17.00 WIB.",
                'venue' => 'Istora Senayan',
                'address' => 'Jl. Pintu Satu Senayan, Gelora, Jakarta Pusat 10270',
                'city' => 'Jakarta',
                'map_url' => 'https://maps.google.com/?q=Istora+Senayan+Jakarta',
                'official_url' => null,
                'official_source' => null,
                'poster' => 'posters/demo-neon-night-fest.jpg',
                'start_at' => now()->addDays(20)->setTime(19, 0),
                'end_at' => now()->addDays(20)->setTime(23, 30),
                'terms' => "1. Satu tiket berlaku untuk satu orang dan hanya dapat dipindai satu kali.\n2. Tiket yang sudah dibeli tidak dapat dikembalikan.\n3. Pengunjung wajib membawa identitas sesuai nama pada e-ticket.\n4. Dilarang membawa minuman beralkohol, senjata, dan barang berbahaya.\n5. Anak di bawah 15 tahun wajib didampingi orang tua.",
                'rundown' => [
                    ['time' => '17:00', 'activity' => 'Gerbang dibuka & registrasi'],
                    ['time' => '18:30', 'activity' => 'Opening act: Aurora Sky'],
                    ['time' => '19:45', 'activity' => 'Bassline Republic'],
                    ['time' => '21:00', 'activity' => 'DJ Kavira - Neon Set'],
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
                'description' => "EVENT DEMONSTRASI - bukan event nyata. Data ini dipakai untuk menguji alur pemesanan NeonTix.\n\nMalam yang tenang dengan gitar akustik dan vokal yang jujur. Senja Akustik membawa lagu-lagu tentang kota, rindu, dan perjalanan pulang.\n\nKonser ini duduk santai dengan kapasitas terbatas.",
                'venue' => 'Bossanova Ballroom',
                'address' => 'Jl. Pasir Kaliki No. 24, Bandung 40181',
                'city' => 'Bandung',
                'map_url' => 'https://maps.google.com/?q=Bossanova+Ballroom+Bandung',
                'official_url' => null,
                'official_source' => null,
                'poster' => 'posters/demo-senja-akustik.jpg',
                'start_at' => now()->addDays(48)->setTime(18, 30),
                'end_at' => now()->addDays(48)->setTime(22, 0),
                'terms' => "1. Tiket tidak dapat dikembalikan.\n2. Satu QR code untuk satu orang.\n3. Dilarang merekam konser secara komersial.\n4. Datang minimal 30 menit sebelum acara dimulai.",
                'rundown' => [
                    ['time' => '17:30', 'activity' => 'Gerbang dibuka'],
                    ['time' => '18:30', 'activity' => 'Pembuka: Puisi & Gitar'],
                    ['time' => '19:00', 'activity' => 'Rania Putri'],
                    ['time' => '20:00', 'activity' => 'Hujan di Kota - full set'],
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
                'description' => "EVENT DEMONSTRASI - bukan event nyata. Data ini dipakai untuk menguji alur pemesanan NeonTix.\n\nRiff berat, double pedal, dan moshpit yang membara. Metal Forge kembali dengan line-up fiktif dari tiga kota.\n\nEvent 18+ dengan area standing.",
                'venue' => 'Jatim Expo Convention Hall',
                'address' => 'Jl. A. Yani No. 99, Surabaya 60243',
                'city' => 'Surabaya',
                'map_url' => 'https://maps.google.com/?q=Jatim+Expo+Surabaya',
                'official_url' => null,
                'official_source' => null,
                'poster' => 'posters/demo-metal-forge.jpg',
                'start_at' => now()->addDays(68)->setTime(20, 0),
                'end_at' => now()->addDays(69)->setTime(0, 0),
                'terms' => "1. Event khusus 18 tahun ke atas. Identitas akan dicek di pintu.\n2. Tiket tidak dapat dikembalikan.\n3. Dilarang membawa benda tajam dan minuman dari luar.\n4. Pengunjung bertanggung jawab atas keamanan barang bawaan.",
                'rundown' => [
                    ['time' => '19:00', 'activity' => 'Gerbang dibuka'],
                    ['time' => '20:00', 'activity' => 'Hollow Earth'],
                    ['time' => '21:00', 'activity' => 'Blackforge'],
                    ['time' => '22:15', 'activity' => "Inferno's Wrath"],
                    ['time' => '23:30', 'activity' => 'Encore & penutup'],
                ],
                'faqs' => [
                    ['question' => 'Apakah ada area duduk?', 'answer' => 'Tidak. Seluruh area konser berdiri, kecuali area premium yang menyediakan tribun terbatas.'],
                    ['question' => 'Bagaimana parkir di lokasi?', 'answer' => 'Tersedia parkir motor dan mobil di area Jatim Expo dengan tarif flat.'],
                ],
                'artists' => [
                    ['name' => 'Hollow Earth', 'offset' => 0],
                    ['name' => 'Blackforge', 'offset' => 60],
                    ['name' => "Inferno's Wrath", 'offset' => 135],
                ],
                'categories' => [
                    ['name' => 'Regular', 'price' => 300000, 'stock' => 250, 'description' => 'Akses standing area.'],
                    ['name' => 'Premium', 'price' => 600000, 'stock' => 60, 'description' => 'Tribun terbatas + free t-shirt resmi.'],
                ],
            ],
            [
                'title' => 'Neon Night Fest 2025 (Arsip Demo)',
                'genre' => 'EDM / Pop',
                'description' => 'EVENT DEMONSTRASI - bukan event nyata. Contoh event yang sudah berlangsung, dipakai untuk menguji pemisahan event mendatang dan event lampau di halaman pencarian.',
                'venue' => 'Istora Senayan',
                'address' => 'Jl. Pintu Satu Senayan, Gelora, Jakarta Pusat 10270',
                'city' => 'Jakarta',
                'map_url' => null,
                'official_url' => null,
                'official_source' => null,
                'poster' => 'posters/demo-neon-night-past.jpg',
                'start_at' => Carbon::parse('2026-08-22 19:00:00'),
                'end_at' => Carbon::parse('2026-08-22 23:30:00'),
                'terms' => 'Event arsip demonstrasi. Tiket tidak dapat dipesan.',
                'artists' => [
                    ['name' => 'Aurora Sky', 'offset' => 0],
                    ['name' => 'DJ Kavira', 'offset' => 90],
                ],
                'categories' => [
                    ['name' => 'Regular', 'price' => 400000, 'stock' => 0, 'description' => 'Arsip demonstrasi.'],
                ],
            ],
        ];
    }

    private function createDemoProof(): void
    {
        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="720" height="960" viewBox="0 0 720 960">
  <rect width="720" height="960" fill="#09090B"/>
  <rect x="40" y="40" width="640" height="880" rx="24" fill="#18181B" stroke="#292932" stroke-width="2"/>
  <text x="80" y="140" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#FAFAFA">BUKTI TRANSFER DEMO</text>
  <text x="80" y="180" font-family="Arial, sans-serif" font-size="16" fill="#A1A1AA">Dokumen contoh untuk data seeder NeonTix</text>
  <line x1="80" y1="210" x2="640" y2="210" stroke="#292932" stroke-width="2"/>
  <text x="80" y="270" font-family="Arial, sans-serif" font-size="16" fill="#A1A1AA">Bank Tujuan</text>
  <text x="80" y="300" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#FAFAFA">BCA 8830 1122 4455</text>
  <text x="80" y="360" font-family="Arial, sans-serif" font-size="16" fill="#A1A1AA">Penerima</text>
  <text x="80" y="390" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#FAFAFA">PT NeonTix Indonesia</text>
  <text x="80" y="450" font-family="Arial, sans-serif" font-size="16" fill="#A1A1AA">Nominal</text>
  <text x="80" y="480" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#A3E635">Rp 1.100.542</text>
  <text x="80" y="540" font-family="Arial, sans-serif" font-size="16" fill="#A1A1AA">Berita</text>
  <text x="80" y="570" font-family="Arial, sans-serif" font-size="20" fill="#FAFAFA">TIX-DEMO-NEONTIX</text>
  <rect x="80" y="650" width="560" height="180" rx="16" fill="#A3E635" fill-opacity="0.1" stroke="#65A30D"/>
  <text x="110" y="710" font-family="Arial, sans-serif" font-size="18" fill="#D9F99D">Transaksi Berhasil</text>
  <text x="110" y="745" font-family="Arial, sans-serif" font-size="14" fill="#A1A1AA">Simulasi pembayaran untuk keperluan demo aplikasi.</text>
  <text x="110" y="785" font-family="Arial, sans-serif" font-size="14" fill="#A1A1AA">Bukan bukti transaksi yang sah.</text>
</svg>
SVG;

        Storage::disk('public')->put('payment-proofs/demo-proof.svg', $svg);
    }
}

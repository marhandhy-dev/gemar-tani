<?php

namespace App\Database\Seeds;

use App\Models\{ArticleModel, BookingModel, CommunityUpdateModel, GalleryModel, ListingModel, SitePageModel, UserModel};
use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    private array $ids = [];

    public function run(): void
    {
        if (ENVIRONMENT === 'production') {
            throw new \RuntimeException('DemoSeeder tidak boleh dijalankan di produksi.');
        }
        $this->users();
        $this->content();
        $this->listings();
        $this->bookings();
    }

    private function users(): void
    {
        $users = model(UserModel::class);
        $rows = [
            // kunci, nama, HP, dusun, kategori, terverifikasi
            ['slamet', 'Pak Slamet',     '081234567001', 'Dusun Krajan', ['penyedia_alat'], 1],
            ['hendro', 'Pak Hendro',     '081234567002', 'Dusun Kulon',  ['penyedia_alat'], 1],
            ['parman', 'Pak Parman',     '081234567003', 'Dusun Wetan',  ['buruh'], 1],
            ['darto',  'Pak Darto',      '081234567004', 'Dusun Krajan', ['petani'], 1],
            ['sri',    'Bu Sri Wahyuni', '081234567005', 'Dusun Kulon',  ['petani'], 1],
            ['wahyu',  'Pak Wahyu',      '081234567006', 'Dusun Tengah', ['petani'], 1],
            ['joko',   'Pak Joko',       '081234567007', 'Dusun Wetan',  ['petani'], 1],
            ['andi',   'Mas Andi',       '081234567008', 'Dusun Krajan', ['petani'], 1],
            ['karyo',  'Pak Karyo',      '081234567009', 'Dusun Wetan',  ['petani'], 1],
            ['lestari','Bu Lestari',     '081234567010', 'Dusun Kulon',  ['petani'], 1],
            ['rudi',   'Pak Rudi',       '081234567011', 'Dusun Tengah', ['buruh'], 0], // menunggu verifikasi
            ['yuni',   'Bu Yuni',        '081234567012', 'Dusun Krajan', ['petani', 'penyedia_alat'], 0],
        ];
        foreach ($rows as [$key, $name, $phone, $block, $types, $verified]) {
            $id = $users->insert([
                'name' => $name, 'phone' => $phone, 'password' => 'Demo#12345',
                'role' => 'user', 'village_block' => $block,
                'is_verified' => $verified, 'is_active' => 1,
            ], true);
            $users->setTypes((int) $id, $types);
            $this->ids[$key] = (int) $id;
        }
        $this->ids['admin'] = (int) model(UserModel::class)->findByPhone('081100000001')['id'];
    }

    private function content(): void
    {
        $admin = $this->ids['admin'];
        $now   = date('Y-m-d H:i:s');

        model(SitePageModel::class)->insert([
            'slug' => 'tentang-kami',
            'title' => 'Tentang Kami',
            'updated_by' => $admin,
            'content' => json_encode([
                'judul'   => 'Gotong Royong Digital untuk Pertanian Desa',
                'profil'  => 'Gemar Tani dikelola oleh pengurus kelompok tani untuk memudahkan warga menyewa traktor, combine harvester, dan regu buruh tani terpercaya dengan tarif transparan serta pemesanan langsung ke WhatsApp.',
                'visi'    => 'Mewujudkan pertanian desa yang mandiri, produktif, dan saling menguntungkan melalui keterbukaan akses alat mesin pertanian, tenaga kerja, dan informasi harga pasar bagi seluruh warga.',
                'misi'    => [
                    'Memverifikasi setiap anggota warga dusun agar transaksi sewa aman.',
                    'Menyelaraskan jadwal traktor dan combine harvester antar blok sawah.',
                    'Menyediakan pembaruan harga komoditas desa secara berkala.',
                ],
                'pengurus' => [
                    ['nama' => 'Pak Harto', 'jabatan' => 'Ketua Kelompok Tani'],
                    ['nama' => 'Mas Hendri', 'jabatan' => 'Sekretaris'],
                    ['nama' => 'Bu Siti Aminah', 'jabatan' => 'Bendahara'],
                    ['nama' => 'Pak Slamet', 'jabatan' => 'Admin Verifikator'],
                ],
                'alamat' => 'Balai Tani Dusun Krajan, Kecamatan Sukamaju',
                'jam'    => 'Senin - Sabtu, 07.00 - 16.00 WIB',
                'wa'     => '6281122334455',
            ], JSON_UNESCAPED_UNICODE),
        ]);

        $gallery = model(GalleryModel::class);
        foreach ([
            ['Panen Raya Padi Blok Tengah', 'Panen Raya', '2026-12-04', 'Warga Dusun Tengah memanen 12 hektar sawah serentak menggunakan dua unit combine harvester desa.'],
            ['Olah Lahan Traktor Roda 4', 'Alat & Mesin', '2026-11-29', 'Persiapan lahan pra-tanam di Blok Krajan berjalan lebih cepat berkat jadwal sewa terkoordinasi.'],
            ['Praktik Tanam Jajar Legowo', 'Pelatihan Tani', '2026-11-21', 'Regu tanam Dusun Kulon mengikuti praktik jarak tanam optimal untuk meningkatkan hasil gabah.'],
            ['Kerja Bakti Saluran Irigasi', 'Lahan Desa', '2026-11-15', 'Pembersihan saluran irigasi primer memastikan aliran air merata ke seluruh petak sawah warga.'],
            ['Panen Jagung Dusun Wetan', 'Panen Raya', '2026-11-08', 'Hasil panen jagung musim kemarau mencapai kualitas kadar air kering simpan yang baik.'],
            ['Hamparan Sawah Blok Kidul', 'Lahan Desa', '2026-11-01', 'Pemandangan pagi areal persawahan produktif seluas 45 hektar milik warga.'],
        ] as $i => [$title, $cat, $date, $caption]) {
            $gallery->insert(['uploaded_by' => $admin, 'title' => $title, 'category' => $cat,
                'taken_at' => $date, 'caption' => $caption, 'sort_order' => $i + 1]);
        }

        $articles = model(ArticleModel::class);
        foreach ([
            ['Jadwal Tanam Padi Musim Hujan Dimulai Pekan Depan', 'jadwal-tanam-padi-musim-hujan', 'Berita Desa'],
            ['Cara Mengatasi Wereng Coklat Tanpa Merusak Musuh Alami', 'mengatasi-wereng-coklat', 'Tips Budidaya'],
            ['Harga Gabah Kering Panen Stabil di Awal Desember', 'harga-gabah-awal-desember', 'Info Harga'],
        ] as $i => [$title, $slug, $cat]) {
            $articles->insert(['author_id' => $admin, 'title' => $title, 'slug' => $slug, 'category' => $cat,
                'content' => '<p>Isi artikel contoh. Ganti dengan tulisan asli dari admin.</p>',
                'status' => 'terbit', 'published_at' => date('Y-m-d H:i:s', strtotime("-{$i} days"))]);
        }

        $updates = model(CommunityUpdateModel::class);
        $updates->insert(['author_id' => $admin, 'type' => 'harga', 'commodity' => 'padi', 'title' => 'Gabah Kering Panen',
            'price' => 6500, 'price_unit' => 'per_kg', 'published_at' => $now]);
        $updates->insert(['author_id' => $admin, 'type' => 'harga', 'commodity' => 'jagung', 'title' => 'Jagung Pipil Kering',
            'price' => 5300, 'price_unit' => 'per_kg', 'published_at' => $now]);
        $updates->insert(['author_id' => $admin, 'type' => 'pengumuman', 'title' => 'Rapat Anggota Sabtu Pekan Ini',
            'body' => 'Rapat pembahasan jadwal tanam digelar di Balai Tani, Sabtu pukul 19.30 WIB.', 'published_at' => $now]);
    }

    private function listings(): void
    {
        $l = model(ListingModel::class);
        $rows = [
            // kunci, pemilik, jenis, komoditas, judul, harga, satuan, moderasi, catatan
            ['traktor', 'slamet', 'alat',  'padi',   'Traktor Quick G1000',       650000,  'per_hektar', 'disetujui', null],
            ['combine', 'hendro', 'alat',  'padi',   'Combine Harvester Kubota',  1800000, 'per_hektar', 'disetujui', null],
            ['pompa',   'slamet', 'alat',  'umum',   'Pompa Air Diesel 4 Inci',   150000,  'per_hari',   'disetujui', null],
            ['regu',    'parman', 'buruh', 'padi',   'Regu Tanam Padi',           120000,  'per_hari',   'disetujui', null],
            ['panen',   'parman', 'buruh', 'jagung', 'Regu Panen Jagung',         110000,  'per_hari',   'menunggu',  null],
            ['perontok','hendro', 'alat',  'padi',   'Mesin Perontok Padi',       400000,  'per_hari',   'menunggu',  null],
            ['mini',    'slamet', 'alat',  'umum',   'Traktor Mini Kubota',       500000,  'per_hektar', 'ditolak',   'Foto alat kurang jelas, mohon unggah ulang.'],
        ];
        foreach ($rows as [$key, $owner, $type, $commodity, $title, $price, $unit, $mod, $note]) {
            $this->ids['l_' . $key] = (int) $l->insert([
                'user_id' => $this->ids[$owner], 'listing_type' => $type, 'commodity' => $commodity,
                'title' => $title, 'description' => 'Deskripsi contoh untuk ' . $title . '.',
                'price' => $price, 'price_unit' => $unit, 'location_note' => 'Melayani seluruh dusun',
                'availability_status' => 'tersedia', 'moderation_status' => $mod, 'moderation_note' => $note,
            ], true);
        }
    }

    private function bookings(): void
    {
        $b = model(BookingModel::class);
        $rows = [
            // iklan, pemesan, penyedia, tanggal, jumlah, status
            ['traktor', 'darto',  'slamet', '2026-12-14', '2 hektar',    'menunggu'],
            ['combine', 'sri',    'hendro', '2026-12-15', '3 hektar',    'dikonfirmasi'],
            ['traktor', 'wahyu',  'slamet', '2026-12-13', '1,5 hektar',  'menunggu'],      // bentrok dengan baris berikutnya
            ['traktor', 'joko',   'slamet', '2026-12-13', '2 hektar',    'dikonfirmasi'],
            ['regu',    'andi',   'parman', '2026-12-06', '5 orang',     'selesai'],
            ['pompa',   'lestari','slamet', '2026-12-08', '1 unit',      'batal'],
            ['combine', 'karyo',  'hendro', '2026-12-02', '2 hektar',    'kedaluwarsa'],
        ];
        foreach ($rows as [$listing, $req, $prov, $date, $qty, $status]) {
            $b->insert([
                'listing_id' => $this->ids['l_' . $listing], 'requester_id' => $this->ids[$req],
                'provider_id' => $this->ids[$prov], 'target_date' => $date,
                'quantity_or_area' => $qty, 'location_note' => 'Blok sawah dekat balai tani', 'status' => $status,
            ]);
        }
    }
}
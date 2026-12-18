<?php

namespace Database\Seeders;

use App\Models\Notifikasi;
use App\Models\PaymentStatus;
use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Models\User;
use App\Services\PesanPengingatTagihan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // firstOrCreate agar seeder aman dijalankan ulang pada database yang
        // sudah memiliki user admin (tidak menimpa password yang ada).
        User::firstOrCreate(
            ['email' => 'sucisukmawati359@gmail.com'],
            [
                'name' => 'admin',
                'password' => 'password123',
            ],
        );

        // Pelanggan contoh untuk notifikasi. firstOrCreate agar data pelanggan
        // asli dengan ID yang sama tidak tertimpa saat seeder dijalankan ulang.
        $pelangganSatu = Pelanggan::firstOrCreate(
            ['id_pelanggan' => '221400001001'],
            [
                'nama' => 'Pelanggan Contoh Satu',
                'unit' => '22140',
                'nomor_telepon' => '081200000001',
                'alamat' => 'Jl. Merdeka No. 1, Pelaiahri',
                'status' => 'aktif',
                'status_pembayaran' => 'Belum Bayar',
            ],
        );

        $pelangganDua = Pelanggan::firstOrCreate(
            ['id_pelanggan' => '221400001002'],
            [
                'nama' => 'Pelanggan Contoh Dua',
                'unit' => '22140',
                'nomor_telepon' => '081200000002',
                'alamat' => 'Jl. A. Yani No. 2, Pelaiahri',
                'status' => 'aktif',
                'status_pembayaran' => 'Belum Lunas',
            ],
        );

        $pelangganTiga = Pelanggan::firstOrCreate(
            ['id_pelanggan' => '221400001003'],
            [
                'nama' => 'Pelanggan Contoh Tiga',
                'unit' => '22140',
                'nomor_telepon' => '081200000003',
                'alamat' => 'Jl. Sudirman No. 3, Pelaiahri',
                'status' => 'aktif',
                'status_pembayaran' => 'Sudah Lunas',
            ],
        );

        foreach (['Belum Bayar', 'Belum Lunas', 'Sudah Lunas'] as $paymentStatus) {
            PaymentStatus::firstOrCreate(['name' => $paymentStatus]);
        }

        $periode = now()->format('m/Y');

        $contohNotifikasis = [
            [
                'pelanggan_id' => $pelangganSatu->id_pelanggan,
                'payment_status' => 'Belum Bayar',
                'judul' => "Pengingat Tagihan Periode {$periode}",
                'pesan' => "Yth. Pelanggan Contoh Satu, tagihan listrik periode {$periode} untuk ID pelanggan 221400001001 telah tersedia. Mohon melakukan pembayaran. Jika sudah membayar, abaikan pesan ini. Terima kasih.",
                'tipe' => 'pengingat_tagihan',
                'status' => Notifikasi::STATUS_TERKIRIM,
                'dikirim_pada' => now()->subDay(),
                'dibaca_pada' => now()->subHours(2),
            ],
            [
                // Terkirim tetapi belum dibaca (dibaca_pada masih null).
                'pelanggan_id' => $pelangganDua->id_pelanggan,
                'payment_status' => 'Belum Lunas',
                'judul' => "Pengingat Tagihan Periode {$periode}",
                'pesan' => "Yth. Pelanggan Contoh Dua, tagihan listrik periode {$periode} untuk ID pelanggan 221400001002 telah tersedia. Mohon melakukan pembayaran. Jika sudah membayar, abaikan pesan ini. Terima kasih.",
                'tipe' => 'pengingat_tagihan',
                'status' => Notifikasi::STATUS_TERKIRIM,
                'dikirim_pada' => now()->subDay(),
                'dibaca_pada' => null,
            ],
            [
                'pelanggan_id' => $pelangganDua->id_pelanggan,
                'payment_status' => 'Belum Lunas',
                'judul' => "Tagihan Periode Sebelumnya {$periode}",
                'pesan' => 'Yth. Pelanggan Contoh Dua, masih terdapat tunggakan tagihan listrik untuk ID pelanggan 221400001002. Mohon segera melakukan pembayaran. Terima kasih.',
                'tipe' => 'pengingat_tagihan',
                'status' => Notifikasi::STATUS_GAGAL,
                'dikirim_pada' => null,
                'dibaca_pada' => null,
            ],
            [
                'pelanggan_id' => $pelangganTiga->id_pelanggan,
                'payment_status' => null,
                'judul' => 'Informasi Pemeliharaan Jaringan',
                'pesan' => 'Yth. Pelanggan Contoh Tiga, akan dilakukan pemeliharaan jaringan di wilayah Anda. Mohon maaf atas ketidaknyamanannya.',
                'tipe' => 'informasi',
                'status' => Notifikasi::STATUS_BELUM_TERKIRIM,
                'dikirim_pada' => null,
                'dibaca_pada' => null,
            ],
        ];

        foreach ($contohNotifikasis as $notifikasi) {
            Notifikasi::updateOrCreate(
                [
                    'pelanggan_id' => $notifikasi['pelanggan_id'],
                    'judul' => $notifikasi['judul'],
                ],
                $notifikasi,
            );
        }

        foreach ((new PesanPengingatTagihan)->templates() as $index => $template) {
            TemplateNotifikasi::updateOrCreate(
                ['nama' => $template['nama']],
                [
                    'jadwal' => $template['jadwal'],
                    'keterangan' => $template['keterangan'],
                    'isi' => $template['template'],
                    'urutan' => $index + 1,
                    'aktif' => true,
                ],
            );
        }
    }
}

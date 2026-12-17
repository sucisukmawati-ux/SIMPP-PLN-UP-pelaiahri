<?php

namespace Tests\Unit;

use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Services\PesanPengingatTagihan;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PesanPengingatTagihanTest extends TestCase
{
    public function test_render_mengisi_semua_variabel_dari_data_pelanggan(): void
    {
        $pelanggan = new Pelanggan([
            'id_pelanggan' => '221400001001',
            'nama' => 'Budi Santoso',
            'nomor_telepon' => '081234567890',
            'total_tagihan' => 150000,
            'status_pembayaran' => 'Belum Bayar',
        ]);

        $pesan = (new PesanPengingatTagihan)->render(
            $pelanggan,
            Carbon::parse('2026-12-01'),
            Carbon::parse('2026-12-20'),
        );

        $expected = <<<'TEXT'
Assalamualaikum wr.wb 👋
Halo Bapak/Ibu Budi Santoso! ⚡
Yuk, jangan sampai lupa bayar listriknya ya 😊

ID Pelanggan: 221400001001
Periode Tagihan: Desember 2026
Jumlah Tagihan: Rp150.000
Tanggal Jatuh Tempo: 20 Desember 2026
Status Pembayaran: Belum Bayar

Diinformasikan bahwa tagihan listrik untuk periode Desember 2026 sebesar Rp150.000 telah diterbitkan dan dapat dibayar mulai saat ini sampai dengan tanggal 20 Desember 2026. 💡
Mohon abaikan pesan ini bila sudah melakukan pelunasan. 🙏
Terima kasih atas perhatian Bapak/Ibu. 🙏
TEXT;

        $this->assertSame($expected, $pesan);
    }

    public function test_render_memakai_fallback_bila_data_pelanggan_kosong(): void
    {
        $pelanggan = new Pelanggan([
            'id_pelanggan' => '221400001002',
            'nama' => null,
            'total_tagihan' => null,
            'status_pembayaran' => null,
        ]);

        $pesan = (new PesanPengingatTagihan)->render(
            $pelanggan,
            Carbon::parse('2026-12-01'),
        );

        $this->assertStringContainsString('Halo Bapak/Ibu Pelanggan!', $pesan);
        $this->assertStringContainsString('Jumlah Tagihan: -', $pesan);
        $this->assertStringContainsString('Status Pembayaran: -', $pesan);
        $this->assertStringContainsString('Tanggal Jatuh Tempo: 31 Desember 2026', $pesan);
        $this->assertStringNotContainsString('{nama_pelanggan}', $pesan);
        $this->assertStringNotContainsString('{nominal_tagihan}', $pesan);
    }

    public function test_templates_berurutan_untuk_siklus_tagihan_bulanan(): void
    {
        $service = new PesanPengingatTagihan;
        $templates = $service->templates();

        $this->assertSame(
            ['Awal Pembayaran', 'Pengingat Jatuh Tempo', 'Pengingat Tunggakan'],
            array_column($templates, 'nama'),
        );
        $this->assertSame(['Bulanan', 'Bulanan', 'Bulanan'], array_column($templates, 'jadwal'));

        foreach ($templates as $template) {
            foreach ([
                'ID Pelanggan: {id_pelanggan}',
                'Periode Tagihan: {periode_bulan}',
                'Jumlah Tagihan: {nominal_tagihan}',
                'Tanggal Jatuh Tempo: {tanggal_jatuh_tempo}',
                'Status Pembayaran: {status_pembayaran}',
                'Diinformasikan bahwa tagihan listrik untuk periode {periode_bulan} sebesar {nominal_tagihan} telah diterbitkan dan dapat dibayar mulai saat ini sampai dengan tanggal {tanggal_jatuh_tempo}.',
                'Mohon abaikan pesan ini bila sudah melakukan pelunasan.',
                'Terima kasih atas perhatian Bapak/Ibu.',
            ] as $fragment) {
                $this->assertStringContainsString($fragment, $template['template']);
            }
        }

        $pelanggan = new Pelanggan([
            'id_pelanggan' => '221400001001',
            'nama' => 'Budi Santoso',
            'total_tagihan' => 150000,
            'status_pembayaran' => 'Belum Bayar',
        ]);
        $periode = Carbon::parse('2026-12-01');

        $awal = $service->renderTemplate($templates[0]['template'], $pelanggan, $periode);
        $tunggakan = $service->renderTemplate($templates[2]['template'], $pelanggan, $periode);

        $this->assertStringContainsString('dapat dibayar mulai saat ini', $awal);
        $this->assertStringContainsString('tercatat sebagai tunggakan', $tunggakan);
        $this->assertStringContainsString('Budi Santoso', $awal);
        $this->assertStringNotContainsString('{nama_pelanggan}', $awal);
        $this->assertStringNotContainsString('{nama_pelanggan}', $tunggakan);
    }

    public function test_dengan_gambar_melampirkan_url_gambar_template(): void
    {
        $service = new PesanPengingatTagihan;
        $template = new TemplateNotifikasi(['gambar' => 'template-notifikasi/banner.jpg']);

        $this->assertSame(
            "Halo!\n\nGambar: ".asset('storage/template-notifikasi/banner.jpg'),
            $service->denganGambar('Halo!', $template),
        );
        $this->assertSame('Halo!', $service->denganGambar('Halo!', null));
        $this->assertSame('Halo!', $service->denganGambar('Halo!', new TemplateNotifikasi));
    }

    public function test_dengan_link_melampirkan_link_url_template(): void
    {
        $service = new PesanPengingatTagihan;
        $template = new TemplateNotifikasi([
            'gambar' => 'template-notifikasi/banner.jpg',
            'link_url' => 'https://simpp.example.com/bayar-tagihan',
        ]);

        $this->assertSame(
            "Halo!\n\nLink: https://simpp.example.com/bayar-tagihan",
            $service->denganLink('Halo!', $template),
        );
        $this->assertSame(
            "Halo!\n\nGambar: ".asset('storage/template-notifikasi/banner.jpg')."\n\nLink: https://simpp.example.com/bayar-tagihan",
            $service->denganLink($service->denganGambar('Halo!', $template), $template),
        );
        $this->assertSame('Halo!', $service->denganLink('Halo!', null));
        $this->assertSame('Halo!', $service->denganLink('Halo!', new TemplateNotifikasi));
    }

    public function test_tautan_whatsapp_menormalisasi_nomor_indonesia(): void
    {
        $pelanggan = new Pelanggan(['nomor_telepon' => '0812-3456-7890']);

        $tautan = (new PesanPengingatTagihan)->tautanWhatsApp($pelanggan, 'Halo');

        $this->assertSame('https://wa.me/6281234567890?text=Halo', $tautan);
        $this->assertNull(
            (new PesanPengingatTagihan)->tautanWhatsApp(new Pelanggan(['nomor_telepon' => null]), 'Halo')
        );
    }
}

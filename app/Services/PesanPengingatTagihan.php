<?php

namespace App\Services;

use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use Carbon\CarbonInterface;

class PesanPengingatTagihan
{
    public const TEMPLATE_AWAL_PEMBAYARAN = <<<'TEXT'
Assalamualaikum wr.wb 👋
Halo Bapak/Ibu {nama_pelanggan}! ⚡
Tagihan listrik periode {periode_bulan} sudah terbit nih, yuk dicek detailnya! 😊

ID Pelanggan: {id_pelanggan}
Periode Tagihan: {periode_bulan}
Jumlah Tagihan: {nominal_tagihan}
Tanggal Jatuh Tempo: {tanggal_jatuh_tempo}
Status Pembayaran: {status_pembayaran}

Diinformasikan bahwa tagihan listrik untuk periode {periode_bulan} sebesar {nominal_tagihan} telah diterbitkan dan dapat dibayar mulai saat ini sampai dengan tanggal {tanggal_jatuh_tempo}. 💡
Yuk, segera lunasi sebelum jatuh tempo supaya tetap terang benderang! ⚡
Mohon abaikan pesan ini bila sudah melakukan pelunasan. 🙏
Terima kasih atas perhatian Bapak/Ibu. ✨
TEXT;

    public const TEMPLATE_PENGINGAT_JATUH_TEMPO = <<<'TEXT'
Assalamualaikum wr.wb 👋
Halo Bapak/Ibu {nama_pelanggan}! ⚡
Yuk, jangan sampai lupa bayar listriknya ya 😊

ID Pelanggan: {id_pelanggan}
Periode Tagihan: {periode_bulan}
Jumlah Tagihan: {nominal_tagihan}
Tanggal Jatuh Tempo: {tanggal_jatuh_tempo}
Status Pembayaran: {status_pembayaran}

Diinformasikan bahwa tagihan listrik untuk periode {periode_bulan} sebesar {nominal_tagihan} telah diterbitkan dan dapat dibayar mulai saat ini sampai dengan tanggal {tanggal_jatuh_tempo}. 💡
Mohon abaikan pesan ini bila sudah melakukan pelunasan. 🙏
Terima kasih atas perhatian Bapak/Ibu. 🙏
TEXT;

    public const TEMPLATE_PENGINGAT_TUNGAKKAN = <<<'TEXT'
Assalamualaikum wr.wb 👋
Halo Bapak/Ibu {nama_pelanggan}! ⚡
Ada info penting nih soal tagihan listrik Bapak/Ibu, yuk disimak! 😊

ID Pelanggan: {id_pelanggan}
Periode Tagihan: {periode_bulan}
Jumlah Tagihan: {nominal_tagihan}
Tanggal Jatuh Tempo: {tanggal_jatuh_tempo}
Status Pembayaran: {status_pembayaran}

Diinformasikan bahwa tagihan listrik untuk periode {periode_bulan} sebesar {nominal_tagihan} telah diterbitkan dan dapat dibayar mulai saat ini sampai dengan tanggal {tanggal_jatuh_tempo}. 💡
Karena tagihan tersebut telah melewati jatuh tempo, pembayaran tercatat sebagai tunggakan. Mohon segera selesaikan pelunasannya ya. 🙏
Mohon abaikan pesan ini bila sudah melakukan pelunasan.
Terima kasih atas perhatian Bapak/Ibu. ✨
TEXT;

    /**
     * @var array<int, string>
     */
    private const NAMA_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function template(): string
    {
        return self::TEMPLATE_PENGINGAT_JATUH_TEMPO;
    }

    /**
     * Templat otomatis bulanan untuk seluruh pelanggan, berurutan mengikuti
     * siklus tagihan: awal pembayaran, pengingat jatuh tempo, lalu tunggakan.
     *
     * @return array<int, array{kunci: string, nama: string, jadwal: string, keterangan: string, template: string}>
     */
    public function templates(): array
    {
        return [
            [
                'kunci' => 'awal_pembayaran',
                'nama' => 'Awal Pembayaran',
                'jadwal' => 'Bulanan',
                'keterangan' => 'Dikirim di awal periode tagihan, saat tagihan listrik diterbitkan.',
                'template' => self::TEMPLATE_AWAL_PEMBAYARAN,
            ],
            [
                'kunci' => 'pengingat_jatuh_tempo',
                'nama' => 'Pengingat Jatuh Tempo',
                'jadwal' => 'Bulanan',
                'keterangan' => 'Dikirim menjelang tanggal jatuh tempo pembayaran.',
                'template' => self::TEMPLATE_PENGINGAT_JATUH_TEMPO,
            ],
            [
                'kunci' => 'pengingat_tunggakan',
                'nama' => 'Pengingat Tunggakan',
                'jadwal' => 'Bulanan',
                'keterangan' => 'Dikirim setelah tanggal jatuh tempo terlewati untuk tagihan yang belum lunas.',
                'template' => self::TEMPLATE_PENGINGAT_TUNGAKKAN,
            ],
        ];
    }

    public function render(
        Pelanggan $pelanggan,
        ?CarbonInterface $periode = null,
        ?CarbonInterface $tanggalJatuhTempo = null,
    ): string {
        return $this->renderTemplate(self::TEMPLATE_PENGINGAT_JATUH_TEMPO, $pelanggan, $periode, $tanggalJatuhTempo);
    }

    public function renderTemplate(
        string $template,
        Pelanggan $pelanggan,
        ?CarbonInterface $periode = null,
        ?CarbonInterface $tanggalJatuhTempo = null,
    ): string {
        $periode ??= now();
        $tanggalJatuhTempo ??= $periode->copy()->endOfMonth();

        return strtr($template, [
            '{nama_pelanggan}' => filled($pelanggan->nama) ? $pelanggan->nama : 'Pelanggan',
            '{id_pelanggan}' => (string) ($pelanggan->id_pelanggan ?: $pelanggan->getAttribute('idpel') ?: '-'),
            '{periode_bulan}' => $this->formatPeriode($periode),
            '{nominal_tagihan}' => $pelanggan->total_tagihan !== null
                ? 'Rp'.number_format((float) $pelanggan->total_tagihan, 0, ',', '.')
                : '-',
            '{tanggal_jatuh_tempo}' => $this->formatTanggal($tanggalJatuhTempo),
            '{status_pembayaran}' => filled($pelanggan->status_pembayaran) ? $pelanggan->status_pembayaran : '-',
        ]);
    }

    public function tautanWhatsApp(Pelanggan $pelanggan, string $pesan): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $pelanggan->nomor_telepon);

        if ($phone === null || $phone === '') {
            return null;
        }

        $phone = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone;

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($pesan);
    }

    /**
     * Sertakan tautan gambar template pada pesan yang dikirim. Alur kirim
     * saat ini memakai tautan WhatsApp (teks), sehingga gambar dilampirkan
     * sebagai URL pada akhir pesan.
     */
    public function denganGambar(string $pesan, ?TemplateNotifikasi $template): string
    {
        $urlGambar = $template?->gambar_url;

        return $urlGambar !== null ? $pesan."\n\nGambar: ".$urlGambar : $pesan;
    }

    /**
     * Sertakan Link / URL template pada pesan yang dikirim bila terisi.
     */
    public function denganLink(string $pesan, ?TemplateNotifikasi $template): string
    {
        return filled($template?->link_url) ? $pesan."\n\nLink: ".$template->link_url : $pesan;
    }

    private function formatPeriode(CarbonInterface $periode): string
    {
        return self::NAMA_BULAN[(int) $periode->format('n')].' '.$periode->format('Y');
    }

    private function formatTanggal(CarbonInterface $tanggal): string
    {
        return (int) $tanggal->format('j').' '.self::NAMA_BULAN[(int) $tanggal->format('n')].' '.$tanggal->format('Y');
    }
}

<x-app-layout title="Dashboard" active="dashboard">
    @php
        $statCards = [
            [
                'label' => 'Total Pelanggan',
                'value' => number_format($totalPelanggan, 0, ',', '.'),
                'delta' => 'IDPEL',
                'positive' => true,
                'note' => 'pelanggan tersimpan',
                'icon' => 'users',
            ],
            [
                'label' => 'Nomor HP',
                'value' => number_format($nomorTeleponCount, 0, ',', '.'),
                'delta' => 'Kontak',
                'positive' => true,
                'note' => 'tersedia di data import',
                'icon' => 'send',
            ],
            [
                'label' => 'Lokasi Terdata',
                'value' => number_format($lokasiCount, 0, ',', '.'),
                'delta' => 'Koordinat',
                'positive' => true,
                'note' => 'latitude dan longitude',
                'icon' => 'check-circle',
            ],
            [
                'label' => 'Total Tagihan Terdata',
                'value' => 'Rp'.number_format($totalTagihan, 0, ',', '.'),
                'delta' => number_format($tagihanCount, 0, ',', '.').' pelanggan',
                'positive' => true,
                'note' => 'nominal yang tercantum di Excel',
                'icon' => 'receipt',
            ],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Header Konten --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
            <div>
                <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#111111]">
                    Dashboard
                </h1>
                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                    Ringkasan pelanggan dan nominal tagihan berdasarkan data yang sudah diimpor.
                </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-[#F4F4F3] px-3 py-1.5 text-[12px] font-medium text-[#6B6B6B]">Data Import</span>
        </div>

        {{-- Baris Filter Pil (Tab Ringkasan / Laporan + Filter Layanan) --}}
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Tampilan Dashboard">
                <button
                    type="button"
                    role="tab"
                    aria-selected="true"
                    data-tab-target="ringkasan"
                    class="rounded-full border border-[#1A1A1A] bg-[#1A1A1A] px-4 py-1.5 text-[13px] font-medium text-white transition"
                >
                    Ringkasan
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="false"
                    data-tab-target="laporan"
                    class="rounded-full border border-[#EAEAEA] bg-white px-4 py-1.5 text-[13px] font-medium text-[#6B6B6B] transition hover:text-[#111111]"
                >
                    Laporan
                </button>
            </div>

        </div>

        {{-- TAB 1: RINGKASAN --}}
        <div data-tab-panel="ringkasan" class="space-y-6">
            {{-- Kartu Statistik 4 Kolom (8 Kartu) --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik utama">
                @foreach ($statCards as $card)
                    <article class="rounded-[14px] border border-[#EAEAEA] bg-white p-5">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[1`px] font-medium text-[#6B6B6B]">{{ $card['label'] }}</p>
                            <span class="text-[#6B6B6B]">
                                @if ($card['icon'] === 'users')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                @elseif ($card['icon'] === 'clock')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                @elseif ($card['icon'] === 'check-circle')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>
                                    </svg>
                                @elseif ($card['icon'] === 'receipt')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>
                                    </svg>
                                @elseif ($card['icon'] === 'send')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                                    </svg>
                                @elseif ($card['icon'] === 'alert-circle')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                                    </svg>
                                @elseif ($card['icon'] === 'tag')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>
                                    </svg>
                                @else
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <p class="mt-3 font-mono text-[22px] font-semibold tracking-tight text-[#111111] tabular-nums xl:text-[24px]">
                            {{ $card['value'] }}
                        </p>

                        <div class="mt-3 flex items-center gap-2">
                            @if ($card['positive'])
                                <span class="inline-flex items-center rounded-full bg-[#DDF5E6] px-2 py-0.5 font-mono text-[11px] font-medium text-[#22A95B]">
                                    {{ $card['delta'] }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-[#FBE3E1] px-2 py-0.5 font-mono text-[11px] font-medium text-[#D9453D]">
                                    {{ $card['delta'] }}
                                </span>
                            @endif
                            <span class="truncate text-[12px] text-[#6B6B6B]">{{ $card['note'] }}</span>
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- Distribusi Tarif --}}
            <section aria-label="Distribusi pelanggan berdasarkan tarif">
                <article class="rounded-[14px] border border-[#EAEAEA] bg-white p-6">
                    <div>
                        <h2 class="text-[15px] font-semibold text-[#111111]">Pelanggan per Tarif</h2>
                        <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Jumlah pelanggan untuk tiap tarif pada data import.</p>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($tarifSummary as $item)
                            <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 text-[13px]">
                                <span class="font-medium text-[#111111]">{{ $item->tarif }}</span>
                                <span class="font-mono tabular-nums text-[#6B6B6B]">{{ number_format($item->jumlah, 0, ',', '.') }}</span>
                                <progress class="col-span-2 h-2 w-full accent-[#22A95B]" max="{{ max($totalPelanggan, 1) }}" value="{{ $item->jumlah }}" aria-label="{{ $item->tarif }}: {{ $item->jumlah }} pelanggan"></progress>
                            </div>
                        @empty
                            <p class="py-6 text-center text-[13px] text-[#6B6B6B]">Belum ada data pelanggan untuk diringkas.</p>
                        @endforelse
                    </div>
                </article>
            </section>
        </div>

        {{-- TAB 2: LAPORAN --}}
        <div data-tab-panel="laporan" class="hidden space-y-5">
            {{-- Filter Status Pelanggan & Tombol Cetak / Ekspor --}}
            <section class="flex flex-col gap-3 rounded-[14px] border border-[#EAEAEA] bg-white p-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        data-print
                        class="inline-flex items-center gap-2 rounded-full border border-[#EAEAEA] bg-white px-4 py-2 text-[13px] font-medium text-[#111111] transition hover:bg-[#F4F4F3]"
                    >
                        <svg class="size-4 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/>
                            <rect x="6" y="14" width="12" height="8" rx="1"/>
                        </svg>
                        Cetak
                    </button>

                    <button
                        type="button"
                        data-export="tabel-laporan-rekap"
                        data-filename="laporan-pelanggan-smpppln"
                        class="inline-flex items-center gap-2 rounded-full bg-[#1A1A1A] px-4 py-2 text-[13px] font-medium text-white transition hover:bg-[#111111]"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" x2="12" y1="15" y2="3"/>
                        </svg>
                        Ekspor
                    </button>
                </div>
            </section>

            {{-- Tabel Pelanggan dan Nominal Tagihan --}}
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAEAEA] px-6 py-4">
                    <div>
                        <h2 class="text-[15px] font-semibold text-[#111111]">Data Pelanggan Terbaru</h2>
                        <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Nominal tagihan berasal dari Excel; periode dan status pembayaran tidak tersedia.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table id="tabel-laporan-rekap" class="w-full min-w-[760px] text-left text-[13px]">
                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[12px] font-medium text-[#6B6B6B]">
                            <tr>
                                <th class="px-6 py-3.5">IDPEL</th>
                                <th class="px-4 py-3.5">Nama Pelanggan</th>
                                <th class="px-4 py-3.5">Tarif / Daya</th>
                                <th class="px-4 py-3.5">No HP</th>
                                <th class="px-4 py-3.5 text-right">Total Tagihan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @forelse ($laporanPelanggan as $row)
                                <tr class="transition hover:bg-[#F4F4F3]/40">
                                    <td class="px-6 py-3.5 font-mono tabular-nums text-[#111111]">{{ $row->id_pelanggan }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $row->nama ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-[#6B6B6B]">{{ $row->tarif ?: '-' }} / {{ $row->daya ? number_format($row->daya, 0, ',', '.').' VA' : '-' }}</td>
                                    <td class="px-4 py-3.5 font-mono tabular-nums text-[#111111]">{{ $row->nomor_telepon ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-right font-mono tabular-nums text-[#111111]">
                                        {{ $row->total_tagihan !== null ? 'Rp'.number_format((float) $row->total_tagihan, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-[13px] text-[#6B6B6B]">Belum ada data pelanggan yang diimpor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t border-[#EAEAEA] bg-[#F4F4F3]/60 font-semibold text-[#111111]">
                            <tr>
                                <td class="px-6 py-3.5" colspan="4">Total nominal pada {{ $laporanPelanggan->count() }} baris terbaru</td>
                                <td class="px-4 py-3.5 text-right font-mono tabular-nums">Rp{{ number_format((float) $laporanPelanggan->sum('total_tagihan'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

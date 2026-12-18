<x-app-layout title="Notifikasi" active="notifikasi">
    @php
        $statCards = [
            [
                'label' => 'Total Notifikasi',
                'value' => number_format($totalNotifikasi, 0, ',', '.'),
                'delta' => 'Semua',
                'positive' => true,
                'note' => 'notifikasi tercatat',
                'icon' => 'message-square',
            ],
            [
                'label' => 'Terkirim',
                'value' => number_format($terkirimCount, 0, ',', '.'),
                'delta' => 'Terkirim',
                'positive' => true,
                'note' => 'berhasil dikirim',
                'icon' => 'send',
            ],
            [
                'label' => 'Gagal',
                'value' => number_format($gagalCount, 0, ',', '.'),
                'delta' => number_format($gagalCount, 0, ',', '.'),
                'positive' => false,
                'note' => 'gagal dikirim',
                'icon' => 'alert-circle',
            ],
            [
                'label' => 'Belum Dibaca',
                'value' => number_format($belumDibacaCount, 0, ',', '.'),
                'delta' => 'Terkirim',
                'positive' => false,
                'note' => 'terkirim, belum dibaca',
                'icon' => 'clock',
            ],
        ];

        $statusLabels = [
            'belum_terkirim' => 'Pending',
            'terkirim' => 'Terkirim',
            'gagal' => 'Gagal',
        ];
    @endphp

    <div class="space-y-6">
        {{-- Header Konten --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
            <div>
                <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#111111]">
                    Notifikasi
                </h1>
                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                    Riwayat notifikasi tagihan dan informasi yang dikirim ke pelanggan.
                </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-[#F4F4F3] px-3 py-1.5 text-[12px] font-medium text-[#6B6B6B]">Notifikasi Pelanggan</span>
        </div>

        {{-- Kartu Statistik --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik notifikasi">
            @foreach ($statCards as $card)
                <article class="rounded-[14px] border border-[#EAEAEA] bg-white p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13px] font-medium text-[#6B6B6B]">{{ $card['label'] }}</p>
                        <span class="text-[#6B6B6B]">
                            @if ($card['icon'] === 'send')
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4Z"/>
                                </svg>
                            @elseif ($card['icon'] === 'alert-circle')
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                                </svg>
                            @elseif ($card['icon'] === 'clock')
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                            @else
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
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

        {{-- Filter Pencarian --}}
        <section class="rounded-[14px] border border-[#EAEAEA] bg-white p-4 print:hidden">
            <form method="GET" action="{{ route('notifikasi.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <label class="grid flex-1 gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                    Nama Pelanggan
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama pelanggan"
                        class="h-9 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                    >
                </label>
                <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B] sm:w-[190px]">
                    Status Pengiriman
                    <select
                        name="status"
                        class="h-9 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition focus:border-[#1A1A1A]"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statusOptions as $option)
                            <option value="{{ $option }}" @selected($status === $option)>{{ $statusLabels[$option] ?? $option }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white transition hover:bg-[#333333]">
                        Cari
                    </button>
                    @if (filled($search) || filled($status))
                        <a href="{{ route('notifikasi.index') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- Tabel Notifikasi --}}
        <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAEAEA] px-6 py-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111111]">Daftar Notifikasi</h2>
                    <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Data notifikasi pelanggan berdasarkan status pengiriman.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-[13px]">
                    <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[12px] font-medium text-[#6B6B6B]">
                        <tr>
                            <th class="px-6 py-3.5">ID Pelanggan</th>
                            <th class="px-4 py-3.5">Nama Pelanggan</th>
                            <th class="px-4 py-3.5">Tipe</th>
                            <th class="px-4 py-3.5">Status Pengiriman</th>
                            <th class="px-5 py-3.5">Tanggal Pengiriman</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAEAEA]">
                        @forelse ($notifikasis as $notifikasi)
                            <tr class="transition hover:bg-[#F4F4F3]/40">
                                <td class="px-6 py-3.5 font-mono tabular-nums text-[#111111]">{{ $notifikasi->pelanggan_id }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $notifikasi->pelanggan?->nama ?: '-' }}</td>
                                <td class="px-4 py-3.5 text-[#6B6B6B]">{{ $notifikasi->tipe }}</td>
                                <td class="px-4 py-3.5">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium',
                                        'bg-emerald-50 text-emerald-700' => $notifikasi->status === 'terkirim',
                                        'bg-rose-50 text-rose-700' => $notifikasi->status === 'gagal',
                                        'bg-amber-50 text-amber-700' => $notifikasi->status === 'belum_terkirim',
                                        'bg-slate-100 text-slate-700' => !in_array($notifikasi->status, ['terkirim', 'gagal', 'belum_terkirim'], true),
                                    ])>{{ $statusLabels[$notifikasi->status] ?? $notifikasi->status }}</span>
                                    @if ($notifikasi->status === 'gagal' && filled($notifikasi->alasan_gagal))
                                        <p class="mt-1 text-[11px] text-rose-600">{{ $notifikasi->alasan_gagal }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-[#6B6B6B]">
                                    {{ $notifikasi->dikirim_pada?->format('d M Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-[13px] text-[#6B6B6B]">Belum ada notifikasi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($notifikasis->hasPages())
                <div class="border-t border-[#EAEAEA] px-6 py-4">
                    {{ $notifikasis->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>

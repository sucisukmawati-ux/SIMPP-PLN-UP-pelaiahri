<x-app-layout title="Pelanggan" active="pelanggan">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
            <div>
                <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#111111]">
                    Pelanggan
                </h1>
                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                    Data pelanggan, tarif, daya, dan nilai tagihan.
                </p>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-[10px] border border-[#B7E4C7] bg-[#DDF5E6] px-4 py-3 text-[13px] text-[#176B37]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('status_pembayaran'))
            <div role="alert" class="rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700">
                {{ $errors->first('status_pembayaran') }}
            </div>
        @endif

        {{-- Baris Tab Pil --}}
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Tampilan Pelanggan">
                <button
                    type="button"
                    role="tab"
                    aria-selected="true"
                    data-tab-target="data-pelanggan"
                    class="rounded-full border border-[#1A1A1A] bg-[#1A1A1A] px-4 py-1.5 text-[13px] font-medium text-white transition"
                >
                    Data Pelanggan
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="false"
                    data-tab-target="tagihan"
                    class="rounded-full border border-[#EAEAEA] bg-white px-4 py-1.5 text-[13px] font-medium text-[#6B6B6B] transition"
                >
                    Tagihan
                </button>
            </div>
        </div>

        {{-- TAB 1: DATA PELANGGAN --}}
        <div data-tab-panel="data-pelanggan" class="space-y-4">
            {{-- Toolbar: Pencarian, Filter Tarif, Impor Excel --}}
            <section class="rounded-[14px] border border-[#EAEAEA] bg-white p-4">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                        <label class="relative flex-1 sm:max-w-xs">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" x2="16.65" y1="21" y2="16.65"/>
                            </svg>
                            <input
                                type="search"
                                data-pelanggan-search
                                placeholder="Cari IDPEL, nama, atau no HP..."
                                class="w-full rounded-full border border-[#EAEAEA] bg-[#F4F4F3] py-2 pl-10 pr-4 text-[13px] text-[#111111] outline-none transition placeholder:text-[#6B6B6B] focus:border-[#1A1A1A] focus:bg-white"
                            >
                        </label>

                        <label class="relative inline-flex items-center">
                            <select
                                data-pelanggan-tarif
                                aria-label="Filter tarif"
                                class="appearance-none rounded-full border border-[#EAEAEA] bg-white py-2 pl-4 pr-9 text-[13px] font-medium text-[#111111] outline-none transition hover:border-[#D4D4D2] focus:border-[#1A1A1A]"
                            >
                                <option value="semua" selected>Semua Tarif</option>
                                @foreach ($tarifOptions as $tarif)
                                    <option value="{{ $tarif }}">{{ $tarif }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 size-3.5 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </label>
                    </div>

                    <a
                        href="{{ route('pelanggan.import.form') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#1A1A1A] px-4 py-2 text-[13px] font-medium text-white transition hover:bg-[#111111]"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" x2="12" y1="3" y2="15"/>
                        </svg>
                        Impor Excel
                    </a>
                </div>
            </section>

            {{-- Tabel Data Pelanggan --}}
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left text-[13px]">
                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[12px] font-medium text-[#6B6B6B]">
                            <tr>
                                <th class="px-6 py-3.5">IDPEL</th>
                                <th class="px-4 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Alamat</th>
                                <th class="px-4 py-3.5">Tarif</th>
                                <th class="px-4 py-3.5">Daya</th>
                                <th class="px-4 py-3.5">No HP</th>
                                <th class="px-4 py-3.5 text-right">Total Tagihan</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @foreach ($pelangganList as $row)
                                <tr
                                    data-pelanggan-row
                                    data-idpel="{{ $row->id_pelanggan }}"
                                    data-nama="{{ $row->nama }}"
                                    data-alamat="{{ $row->alamat ?? '' }}"
                                    data-nomor-kwh="{{ $row->nomor_kwh ?? '' }}"
                                    data-kddk="{{ $row->kddk ?? '' }}"
                                    data-tarif="{{ $row->tarif ?? '' }}"
                                    data-daya="{{ $row->daya ?? '' }}"
                                    data-hp="{{ $row->nomor_telepon ?? '' }}"
                                    data-total="{{ $row->total_tagihan ?? '' }}"
                                    data-status-pembayaran="{{ $row->status_pembayaran }}"
                                    data-status-url="{{ route('pelanggan.payment-status', $row) }}"
                                    data-lat="{{ $row->latitude ?? '' }}"
                                    data-lng="{{ $row->longitude ?? '' }}"
                                    class="transition hover:bg-[#F4F4F3]/40"
                                >
                                    <td class="px-6 py-3.5 font-medium tabular-nums text-[#111111]">{{ $row->id_pelanggan }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">
                                        <button type="button" data-detail-open class="text-left transition hover:text-[#22A95B] hover:underline">
                                            {{ $row->nama ?: '-' }}
                                        </button>
                                    </td>
                                    <td class="max-w-[240px] truncate px-4 py-3.5 text-[#6B6B6B]">{{ $row->alamat ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-[#111111]">{{ $row->tarif ?: '-' }}</td>
                                    <td class="px-4 py-3.5 font-medium tabular-nums text-[#111111]">{{ $row->daya ? number_format($row->daya, 0, ',', '.').' VA' : '-' }}</td>
                                    <td class="px-4 py-3.5 font-medium tabular-nums text-[#111111]">{{ $row->nomor_telepon ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-right font-medium tabular-nums text-[#111111]">
                                        {{ $row->total_tagihan !== null ? 'Rp'.number_format((float) $row->total_tagihan, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <button
                                            type="button"
                                            data-detail-open
                                            class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAEA] bg-white px-3 py-1.5 text-[12px] font-medium text-[#111111] transition hover:border-[#1A1A1A] hover:bg-[#F4F4F3]"
                                        >
                                            <svg class="size-3.5 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p data-pelanggan-empty @class(['px-6 py-8 text-center text-[13px] text-[#6B6B6B]', 'hidden' => $pelangganList->isNotEmpty()])>
                    {{ $pelangganList->isEmpty() ? 'Belum ada data pelanggan. Impor file Excel untuk menampilkan data.' : 'Tidak ada pelanggan yang sesuai dengan pencarian atau filter.' }}
                </p>
            </section>
        </div>

        {{-- TAB 2: TAGIHAN --}}
        <div data-tab-panel="tagihan" class="hidden space-y-4">
            <section class="flex flex-col gap-3 rounded-[14px] border border-[#EAEAEA] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-3">
                    <label for="tagihan-status-filter" class="relative inline-flex items-center">
                            <select
                                id="tagihan-status-filter"
                                data-tagihan-status
                                class="appearance-none rounded-full border border-[#EAEAEA] bg-white py-2 pl-4 pr-9 text-[13px] font-medium text-[#111111] outline-none transition hover:border-[#D4D4D2] focus:border-[#1A1A1A]"
                            >
                                <option value="semua">Semua Status</option>
                                @foreach ($paymentStatusOptions as $paymentStatus)
                                    <option value="{{ $paymentStatus }}">{{ $paymentStatus }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 size-3.5 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </label>
                </div>

                <button
                    type="button"
                    data-notif-open
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#1A1A1A] px-4 py-2 text-[13px] font-medium text-white transition hover:bg-[#111111]"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                    </svg>
                    Kirim Notifikasi
                </button>
            </section>

            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[880px] text-left text-[13px]">
                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[12px] font-medium text-[#6B6B6B]">
                            <tr>
                                <th class="px-6 py-3.5">IDPEL</th>
                                <th class="px-4 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Tarif / Daya</th>
                                <th class="px-4 py-3.5">No HP</th>
                                <th class="px-4 py-3.5">Status Pembayaran</th>
                                <th class="px-4 py-3.5 text-right">Total</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @forelse ($tagihanList as $row)
                                <tr
                                    data-tagihan-row
                                    data-idpel="{{ $row->id_pelanggan }}"
                                    data-nama="{{ $row->nama }}"
                                    data-alamat="{{ $row->alamat ?? '' }}"
                                    data-nomor-kwh="{{ $row->nomor_kwh ?? '' }}"
                                    data-kddk="{{ $row->kddk ?? '' }}"
                                    data-tarif="{{ $row->tarif ?? '' }}"
                                    data-daya="{{ $row->daya ?? '' }}"
                                    data-hp="{{ $row->nomor_telepon ?? '' }}"
                                    data-total="{{ $row->total_tagihan }}"
                                    data-status-pembayaran="{{ $row->status_pembayaran }}"
                                    data-status-url="{{ route('pelanggan.payment-status', $row) }}"
                                    data-lat="{{ $row->latitude ?? '' }}"
                                    data-lng="{{ $row->longitude ?? '' }}"
                                    class="transition hover:bg-[#F4F4F3]/40"
                                >
                                    <td class="px-6 py-3.5 font-medium text-[#111111]">{{ $row->id_pelanggan }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $row->nama ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-[#6B6B6B]">{{ $row->tarif ?: '-' }} / {{ $row->daya ? number_format($row->daya, 0, ',', '.').' VA' : '-' }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $row->nomor_telepon ?: '-' }}</td>
                                    <td class="px-4 py-3.5">
                                        <span data-tagihan-status-label @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-[11px] font-medium',
                                            'bg-amber-50 text-amber-700' => $row->status_pembayaran === 'Belum Bayar',
                                            'bg-rose-50 text-rose-700' => $row->status_pembayaran === 'Belum Lunas',
                                            'bg-blue-50 text-blue-700' => $row->status_pembayaran === 'Janji Bayar',
                                            'bg-emerald-50 text-emerald-700' => $row->status_pembayaran === 'Sudah Lunas',
                                            'bg-slate-100 text-slate-700' => !in_array($row->status_pembayaran, ['Belum Bayar', 'Belum Lunas', 'Janji Bayar', 'Sudah Lunas'], true),
                                        ])>{{ $row->status_pembayaran }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono tabular-nums text-[#111111]">Rp{{ number_format((float) $row->total_tagihan, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3.5 text-right">
                                        <button
                                            type="button"
                                            data-detail-open
                                            class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAEA] bg-white px-3 py-1.5 text-[12px] font-medium text-[#111111] transition hover:border-[#1A1A1A] hover:bg-[#F4F4F3]"
                                        >
                                            <svg class="size-3.5 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-[13px] text-[#6B6B6B]">Belum ada nilai tagihan yang dapat ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p data-tagihan-empty class="hidden px-6 py-8 text-center text-[13px] text-[#6B6B6B]">Tidak ada pelanggan dengan status pembayaran tersebut.</p>
            </section>
        </div>

        {{-- Modal Kirim Notifikasi --}}
        <div
            data-notif-modal
            data-progress-url="{{ route('notifikasi.kirim.progress', ['batch' => '__BATCH__']) }}"
            data-retry-url="{{ route('notifikasi.kirim.retry', ['batch' => '__BATCH__']) }}"
            class="fixed inset-0 z-[65] hidden"
            role="dialog"
            aria-modal="true"
            aria-labelledby="notif-modal-title"
        >
            <div class="fixed inset-0 bg-[#111111]/25 backdrop-blur-[2px]" data-notif-close aria-hidden="true"></div>

            <div class="relative flex min-h-full items-center justify-center p-4">
                <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-lg flex-col overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#EAEAEA] px-4 py-3 sm:px-6 sm:py-4">
                        <div>
                            <h2 id="notif-modal-title" class="text-[15px] font-semibold text-[#111111]">Kirim Notifikasi</h2>
                            <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Kirim pesan WhatsApp ke pelanggan sesuai template dan status pembayaran.</p>
                        </div>
                        <button
                            type="button"
                            data-notif-close
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-full text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111]"
                            aria-label="Tutup kirim notifikasi"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form data-notif-form method="POST" action="{{ route('notifikasi.kirim') }}" class="flex min-h-0 flex-col">
                        @csrf

                        <div class="min-h-0 space-y-4 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">
                            <div data-notif-error class="hidden rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700" role="alert"></div>

                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Jenis Notifikasi
                                <div class="relative">
                                    <select
                                        name="template_id"
                                        data-notif-template
                                        required
                                        class="h-10 w-full appearance-none rounded-[9px] border border-[#EAEAEA] bg-white pl-3 pr-10 text-[13px] font-normal text-[#111111] outline-none transition focus:border-[#1A1A1A]"
                                    >
                                        <option value="" disabled selected>Pilih template notifikasi</option>
                                        @foreach ($notificationTemplates as $template)
                                            <option value="{{ $template->id }}">{{ $template->nama }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[#6B6B6B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </div>
                                @if ($notificationTemplates->isEmpty())
                                    <span class="font-normal text-[#A0A0A0]">Belum ada template aktif. Tambahkan template di menu Notifikasi → Template Pengiriman.</span>
                                @endif
                            </label>

                            <fieldset class="grid gap-2">
                                <legend class="text-[12px] font-medium text-[#6B6B6B]">Status Pelanggan Penerima <span class="font-normal text-[#A0A0A0]">(bisa lebih dari satu)</span></legend>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @forelse ($notificationStatusOptions as $statusOption)
                                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-[10px] border border-[#EAEAEA] bg-white px-3 py-2.5 text-[13px] text-[#111111] transition hover:border-[#D4D4D2] has-[:checked]:border-[#1A1A1A] has-[:checked]:bg-[#F4F4F3]">
                                            <span class="flex items-center gap-2">
                                                <input
                                                    type="checkbox"
                                                    name="status_pembayaran[]"
                                                    value="{{ $statusOption['name'] }}"
                                                    data-notif-status
                                                    data-count="{{ $statusOption['count'] }}"
                                                    class="size-4 rounded border-[#D4D4D2] accent-[#1A1A1A]"
                                                >
                                                {{ $statusOption['name'] }}
                                            </span>
                                            <span class="rounded-full bg-[#F4F4F3] px-2 py-0.5 text-[11px] font-medium tabular-nums text-[#6B6B6B]">{{ number_format($statusOption['count'], 0, ',', '.') }}</span>
                                        </label>
                                    @empty
                                        <p class="text-[12px] text-[#6B6B6B]">Belum ada status pembayaran di database.</p>
                                    @endforelse
                                </div>
                            </fieldset>

                            <div class="rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3]/60 px-4 py-3 text-[13px] font-medium text-[#111111]">
                                <span data-notif-count>Akan dikirim ke 0 pelanggan</span>
                            </div>

                            <div data-notif-progress-wrap class="hidden space-y-2 rounded-[10px] border border-[#EAEAEA] bg-white px-4 py-3">
                                <div class="flex items-center justify-between gap-3 text-[12px] font-medium text-[#6B6B6B]">
                                    <span>Progres pengiriman</span>
                                    <span data-notif-progress-text class="font-mono tabular-nums text-[#111111]">0/0</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-[#F4F4F3]">
                                    <div data-notif-progress-bar class="h-full w-0 rounded-full bg-[#22A95B] transition-all duration-300"></div>
                                </div>
                            </div>

                            <div data-notif-result class="hidden space-y-3 rounded-[10px] border px-4 py-3 text-[13px]">
                                <p data-notif-result-message class="font-medium"></p>
                                <div data-notif-failures-wrap class="hidden space-y-2">
                                    <ul data-notif-failures class="max-h-40 space-y-1 overflow-y-auto text-[12px]"></ul>
                                </div>
                                <button
                                    type="button"
                                    data-notif-retry
                                    class="hidden inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#111111] transition hover:bg-[#F4F4F3]"
                                >
                                    Kirim ulang yang gagal
                                </button>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EAEAEA] px-4 py-3 sm:px-6">
                            <button
                                type="button"
                                data-notif-close
                                class="inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3]"
                            >
                                Tutup
                            </button>
                            <button
                                type="submit"
                                data-notif-submit
                                class="inline-flex h-9 items-center justify-center gap-2 rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white transition hover:bg-[#333333] disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                <svg data-notif-spinner class="hidden size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span data-notif-submit-label>Kirim Notifikasi Sekarang</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Detail Pelanggan --}}
        <div data-detail-modal class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-labelledby="detail-pelanggan-title">
            <div class="fixed inset-0 bg-[#111111]/25 backdrop-blur-[2px]" data-detail-close aria-hidden="true"></div>

            <div class="relative flex min-h-full items-center justify-center p-4">
                <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-2xl flex-col overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#EAEAEA] px-4 py-3 sm:px-6 sm:py-4">
                        <div>
                            <h2 id="detail-pelanggan-title" class="text-[15px] font-semibold text-[#111111]">Detail Pelanggan</h2>
                            <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Informasi pelanggan dan nilai tagihan dari file import.</p>
                        </div>
                        <button
                            type="button"
                            data-detail-close
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-full text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111]"
                            aria-label="Tutup detail"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="min-h-0 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">
                        <div class="grid items-center gap-3">
                            <div class="item-center mx-auto justify-center">
                                <p data-detail-nama class="truncate text-[15px] font-semibold text-[#111111]">-</p>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <dl class="grid content-start gap-y-3 text-[13px]">
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">IDPEL</dt>
                                    <dd data-detail-idpel class="mt-0.3 text-[#111111] text-[13px]">-</dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Alamat</dt>
                                    <dd data-detail-alamat class="mt-0.5 text-[#111111]">-</dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">NOMORKWH</dt>
                                    <dd data-detail-nomor-kwh class="mt-0.5 font-medium tabular-nums text-[#111111]">-</dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">KDDK</dt>
                                    <dd data-detail-kddk class="mt-0.5 font-medium text-[#111111]">-</dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Tarif / Daya</dt>
                                    <dd data-detail-tarifdaya class="mt-0.5 text-[#111111]">-</dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">No HP</dt>
                                    <dd data-detail-hp class="mt-0.5 font-medium tabular-nums text-[#111111]">-</dd>
                                </div>
                            </dl>

                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Lokasi Pelanggan</p>
                                    <p data-detail-coords class="font-medium text-[11px] tabular-nums text-[#6B6B6B]">-</p>
                                </div>
                                <div class="mt-2 overflow-hidden rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3]">
                                    <iframe
                                        data-detail-map
                                        title="Peta lokasi pelanggan"
                                        class="h-70 w-full border-0"
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                    ></iframe>
                                </div>
                                <a
                                    data-detail-map-link
                                    href="#"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-flex items-center gap-1.5 text-[12px] font-medium text-[#111111] transition hover:text-[#22A95B]"
                                >
                                    Buka di peta
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M15 3h6v6"/>
                                        <path d="M10 14 21 3"/>
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="mt-5 rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3]/50 p-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Total Tagihan di Excel</p>
                                <p data-detail-total class="mt-1 font-mono text-[20px] font-semibold tabular-nums text-[#111111]">-</p>
                            </div>
                        </div>

                        <form data-payment-status-form method="POST" class="mt-4 rounded-[10px] border border-[#EAEAEA] p-4">
                            @csrf
                            <div class="grid gap-2">
                                <label for="detail-payment-status" class="text-[11px] font-medium uppercase tracking-wide text-[#6B6B6B]">
                                    Status Pembayaran
                                </label>
                                <div class="flex items-center gap-3">
                                    <div class="relative min-w-0 flex-1">
                                        <select
                                            id="detail-payment-status"
                                            data-detail-status
                                            name="status_pembayaran"
                                            required
                                            class="h-10 w-full appearance-none rounded-[13px] border border-[#EAEAEA] bg-white pl-4 pr-10 text-[13px] font-medium text-[#111111] outline-none transition hover:border-[#D4D4D2] focus:border-[#1A1A1A]"
                                        >
                                            @foreach ($paymentStatusOptions as $paymentStatus)
                                                <option value="{{ $paymentStatus }}">{{ $paymentStatus }}</option>
                                            @endforeach
                                        </select>
                                        <svg
                                            class="pointer-events-none absolute right-2 top-1/2 size-4 -translate-y-1/2 text-[#6B6B6B]"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.75"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="m7 10 5 5 5-5"/>
                                        </svg>
                                    </div>
                                    <button
                                        type="submit"
                                        class="h-10 shrink-0 whitespace-nowrap rounded-[13px] bg-[#1A1A1A] px-4 text-[13px] font-medium text-white transition hover:bg-[#111111]"
                                    >
                                        Simpan Status
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EAEAEA] px-4 py-3 sm:px-6 sm:py-4">
                        <button
                            type="button"
                            data-detail-close
                            class="rounded-full border border-[#EAEAEA] bg-white px-4 py-2 text-[13px] font-medium text-[#111111] transition hover:bg-[#F4F4F3]"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            data-payment-status-toast
            role="status"
            aria-live="polite"
            aria-atomic="true"
            class="pointer-events-none fixed right-4 top-4 z-[80] hidden max-w-sm rounded-[12px] border px-4 py-3 text-[13px] font-medium shadow-lg"
        ></div>
    </div>
</x-app-layout>

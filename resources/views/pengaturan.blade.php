@php
    $settingsTabKeys = ['profile', 'delete', 'status', 'history'];
    $requestedTab = request()->query('tab', 'profile');
    $currentSettingsTab = is_string($requestedTab) && in_array($requestedTab, $settingsTabKeys, true)
        ? $requestedTab
        : 'profile';
@endphp

<x-app-layout title="Pengaturan" active="pengaturan">
    <div class="space-y-5">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#111111]">
                    Pengaturan
                </h1>
                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                    Kelola profil akun dan aktivitas data pelanggan.
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-[#F4F4F3] px-3 py-1.5 text-[11px] font-medium text-[#6B6B6B]">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.8 1.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-2.6V20a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1-1.8-1.8.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.6-1H6v-2.6h.2a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1 1.8-1.8.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.6V4h2.6v.2a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.8 1.8-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v2.6H21a1.7 1.7 0 0 0-1.6 1Z"/>
                </svg>
                Pengaturan akun
            </span>
        </header>

        @if ($currentSettingsTab === 'profile')
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white" aria-labelledby="profile-heading">
                <div class="flex items-center gap-3 border-b border-[#EAEAEA] px-5 py-4">
                    <span class="flex size-8 items-center justify-center rounded-full bg-[#F4F4F3] text-[#1A1A1A]" aria-hidden="true">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="7" r="4"/><path d="M4 21a8 8 0 0 1 16 0z"/></svg>
                    </span>
                    <div>
                        <h2 id="profile-heading" class="text-[15px] font-semibold text-[#111111]">Edit Profil</h2>
                        <p class="text-[12px] text-[#6B6B6B]">Ubah informasi akun administrator.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:p-6 lg:grid-cols-[190px_minmax(0,1fr)]">
                    <div class="flex flex-col items-center justify-center rounded-[12px] bg-[#F4F4F3] p-5">
                        <span class="flex size-24 items-center justify-center rounded-full bg-white text-[28px] font-semibold uppercase text-[#1A1A1A] ring-1 ring-[#EAEAEA]">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                        </span>
                        <p class="mt-3 text-center text-[13px] font-medium text-[#111111]">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 text-center text-[11px] text-[#6B6B6B]">Administrator</p>
                    </div>

                    <form class="grid content-start gap-4" aria-label="Informasi profil">
                        <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                            Nama Pengguna
                            <input name="name" type="text" value="{{ auth()->user()->name }}" class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition focus:border-[#1A1A1A]">
                        </label>
                        <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                            Email
                            <input name="email" type="email" value="{{ auth()->user()->email }}" class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition focus:border-[#1A1A1A]">
                        </label>
                        <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                            Password Baru
                            <input name="password" type="password" placeholder="Masukkan password baru" class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]">
                        </label>
                        <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[11px] text-[#8A8A8A]">Penyimpanan perubahan profil belum tersedia.</p>
                            <div class="flex justify-end gap-2">
                                <button type="reset" class="inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3]">
                                    Reset
                                </button>
                                <button type="button" disabled class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white opacity-50">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        @elseif ($currentSettingsTab === 'delete')
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white" aria-labelledby="delete-heading">
                <div class="flex items-center gap-3 border-b border-[#EAEAEA] px-5 py-4">
                    <span class="flex size-8 items-center justify-center rounded-full bg-[#FBE3E1] text-[#D9453D]" aria-hidden="true">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m5 5v5m4-5v5"/></svg>
                    </span>
                    <div>
                        <h2 id="delete-heading" class="text-[15px] font-semibold text-[#111111]">Hapus Pelanggan</h2>
                        <p class="text-[12px] text-[#6B6B6B]">Hapus data pelanggan yang tidak lagi diperlukan.</p>
                    </div>
                </div>
                <div class="grid gap-5 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_260px]">
                    <div class="grid content-start gap-4">
                        <div class="rounded-[10px] border border-[#F2D1CE] bg-[#FEF8F7] p-4">
                            <p class="text-[12px] font-semibold text-[#B93832]">Perhatian</p>
                            <p class="mt-1 text-[12px] leading-5 text-[#6B6B6B]">Penghapusan data bersifat permanen. Pastikan IDPEL yang dimasukkan sudah benar.</p>
                        </div>
                        <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                            IDPEL Pelanggan
                            <input type="text" placeholder="Masukkan IDPEL pelanggan" class="h-10 rounded-[9px] border border-[#EAEAEA] px-3 text-[13px] text-[#111111] outline-none placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]">
                        </label>
                        <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                            Konfirmasi Penghapusan
                            <input type="text" placeholder="Ketik HAPUS untuk konfirmasi" class="h-10 rounded-[9px] border border-[#EAEAEA] px-3 text-[13px] text-[#111111] outline-none placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]">
                        </label>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[11px] text-[#8A8A8A]">Aksi penghapusan belum tersedia.</p>
                            <button type="button" disabled class="inline-flex h-9 items-center justify-center rounded-full bg-[#D9453D] px-4 text-[12px] font-medium text-white opacity-50">
                                Hapus Pelanggan
                            </button>
                        </div>
                    </div>
                    <aside class="flex flex-col justify-center rounded-[12px] bg-[#F4F4F3] p-5">
                        <p class="text-[12px] font-semibold text-[#111111]">Sebelum melanjutkan</p>
                        <ul class="mt-3 grid gap-2 text-[11px] leading-5 text-[#6B6B6B]">
                            <li class="flex gap-2"><span class="font-semibold text-[#111111]">1.</span> Pastikan nomor IDPEL sesuai.</li>
                            <li class="flex gap-2"><span class="font-semibold text-[#111111]">2.</span> Periksa kembali data pelanggan.</li>
                            <li class="flex gap-2"><span class="font-semibold text-[#111111]">3.</span> Data yang dihapus tidak dapat dipulihkan.</li>
                        </ul>
                    </aside>
                </div>
            </section>
        @elseif ($currentSettingsTab === 'status')
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white" aria-labelledby="status-heading">
                <div class="flex flex-col gap-3 border-b border-[#EAEAEA] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex size-8 items-center justify-center rounded-full bg-[#F4F4F3] text-[#1A1A1A]" aria-hidden="true">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2.5" y="6" width="19" height="12" rx="6"/><circle cx="15.5" cy="12" r="3" fill="currentColor"/></svg>
                        </span>
                        <div>
                            <h2 id="status-heading" class="text-[15px] font-semibold text-[#111111]">Kelola Status Pembayaran</h2>
                            <p class="text-[12px] text-[#6B6B6B]">Ubah status pelanggan atau edit daftar pilihan status.</p>
                        </div>
                    </div>
                    <details @if ($errors->has('name') || $errors->has('status')) open @endif class="group">
                        <summary class="inline-flex h-9 cursor-pointer list-none items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#111111] transition hover:bg-[#F4F4F3] marker:hidden [&::-webkit-details-marker]:hidden">
                            Edit Status
                        </summary>
                        <div class="border-t border-[#EAEAEA] bg-[#F4F4F3]/40 p-5 sm:p-6">
                            <div class="mx-auto grid max-w-3xl gap-4">
                                @if ($errors->has('status'))
                                    <div class="rounded-[10px] border border-[#F2D1CE] bg-[#FEF8F7] px-4 py-3 text-[12px] text-[#B93832]" role="alert">
                                        {{ $errors->first('status') }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('payment-statuses.store') }}" class="grid gap-3 rounded-[12px] border border-[#EAEAEA] bg-white p-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                                    @csrf
                                    <label for="new-payment-status" class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                        Tambah status pembayaran
                                        <input
                                            id="new-payment-status"
                                            name="name"
                                            type="text"
                                            maxlength="20"
                                            value="{{ old('name') }}"
                                            placeholder="Contoh: Menunggu Konfirmasi"
                                            class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                                            required
                                        >
                                    </label>
                                    <button type="submit" class="inline-flex h-10 items-center justify-center rounded-full bg-[#1A1A1A] px-5 text-[12px] font-medium text-white transition hover:bg-[#333333]">
                                        Tambah
                                    </button>
                                    @if ($errors->has('name'))
                                        <p class="text-[11px] text-[#B93832] sm:col-span-2" role="alert">{{ $errors->first('name') }}</p>
                                    @endif
                                </form>

                                <div class="overflow-x-auto rounded-[10px] border border-[#EAEAEA] bg-white">
                                    <table class="w-full min-w-[420px] text-left text-[12px]">
                                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[#6B6B6B]">
                                            <tr>
                                                <th class="px-4 py-3 font-medium">Status</th>
                                                <th class="px-4 py-3 font-medium">Pelanggan</th>
                                                <th class="px-4 py-3 text-right font-medium">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EAEAEA]">
                                            @foreach ($paymentStatuses as $paymentStatus)
                                                <tr>
                                                    <td class="px-4 py-3 font-medium text-[#111111]">{{ $paymentStatus->name }}</td>
                                                    <td class="px-4 py-3 text-[#6B6B6B]">{{ $paymentStatus->pelanggans_count }}</td>
                                                    <td class="px-4 py-3">
                                                        <div class="flex justify-end">
                                                            <form method="POST" action="{{ route('payment-statuses.destroy', $paymentStatus) }}" onsubmit="return confirm('Hapus status {{ $paymentStatus->name }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button
                                                                    type="submit"
                                                                    @disabled($paymentStatus->pelanggans_count > 0 || $paymentStatuses->count() <= 1)
                                                                    class="inline-flex h-8 items-center justify-center rounded-full border border-[#F2D1CE] bg-white px-3 text-[11px] font-medium text-[#B93832] transition enabled:hover:bg-[#FEF2F1] disabled:cursor-not-allowed disabled:opacity-40"
                                                                >
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-[11px] text-[#8A8A8A]">Status yang masih dipakai pelanggan dan status terakhir tidak bisa dihapus.</p>
                            </div>
                        </div>
                    </details>
                </div>

                @if (session('status'))
                    <div class="mx-5 mt-5 rounded-[10px] border border-[#B7E4C7] bg-[#EAF7EF] px-4 py-3 text-[12px] font-medium text-[#237348]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->has('status_pembayaran'))
                    <div class="mx-5 mt-4 rounded-[10px] border border-[#F2D1CE] bg-[#FEF8F7] px-4 py-3 text-[12px] text-[#B93832]" role="alert">
                        {{ $errors->first('status_pembayaran') }}
                    </div>
                @endif

                <div class="overflow-x-auto p-5 sm:p-6">
                    <table class="w-full min-w-[720px] text-left text-[12px]">
                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[#6B6B6B]">
                            <tr>
                                <th class="px-4 py-3.5 font-medium">IDPEL</th>
                                <th class="px-4 py-3.5 font-medium">Nama Pelanggan</th>
                                <th class="px-4 py-3.5 font-medium">Status Pembayaran</th>
                                <th class="px-4 py-3.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @forelse ($pelangganList as $pelanggan)
                                <tr class="transition hover:bg-[#F4F4F3]/40">
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $pelanggan->id_pelanggan }}</td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-medium text-[#111111]">{{ $pelanggan->nama ?: '-' }}</p>
                                        <p class="mt-0.5 max-w-[260px] truncate text-[11px] text-[#8A8A8A]">{{ $pelanggan->alamat ?: '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <form method="POST" action="{{ route('pelanggan.payment-status', $pelanggan) }}" class="flex items-center gap-2">
                                            @csrf
                                            <select name="status_pembayaran" class="h-9 min-w-[150px] rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[12px] text-[#111111] outline-none focus:border-[#1A1A1A]">
                                                @foreach ($paymentStatusOptions as $status)
                                                    <option value="{{ $status }}" @selected($pelanggan->status_pembayaran === $status)>{{ $status }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A1A1A] px-3.5 text-[12px] font-medium text-white transition hover:bg-[#333333]">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex justify-end">
                                            <form method="POST" action="{{ route('pelanggan.destroy', $pelanggan) }}" onsubmit="return confirm('Hapus pelanggan {{ $pelanggan->nama ?: $pelanggan->id_pelanggan }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full border border-[#F2D1CE] bg-white px-3.5 text-[12px] font-medium text-[#B93832] transition hover:bg-[#FEF2F1]">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-12 text-center text-[12px] text-[#6B6B6B]">Belum ada data pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <section class="overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white" aria-labelledby="history-heading">
                <div class="flex flex-col gap-1 border-b border-[#EAEAEA] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="history-heading" class="text-[15px] font-semibold text-[#111111]">Riwayat Log</h2>
                        <p class="text-[12px] text-[#6B6B6B]">Catatan aktivitas perubahan data dan akun.</p>
                    </div>
                    <span class="w-fit rounded-full bg-[#F4F4F3] px-3 py-1.5 text-[11px] font-medium text-[#6B6B6B]">Riwayat Aktivitas</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-[12px]">
                        <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[#6B6B6B]">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">Waktu</th>
                                <th class="px-4 py-3.5 font-medium">Pengguna</th>
                                <th class="px-4 py-3.5 font-medium">Aktivitas</th>
                                <th class="px-4 py-3.5 font-medium">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <span class="mx-auto flex size-10 items-center justify-center rounded-full bg-[#F4F4F3] text-[#6B6B6B]" aria-hidden="true">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    </span>
                                    <p class="mt-3 font-medium text-[#111111]">Belum ada aktivitas tercatat</p>
                                    <p class="mt-1 text-[11px] text-[#6B6B6B]">Riwayat log akan muncul setelah pencatatan aktivitas tersedia.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>

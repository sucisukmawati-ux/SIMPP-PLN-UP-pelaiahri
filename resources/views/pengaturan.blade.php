@php
    $settingsTabKeys = ['profile', 'delete', 'history'];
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
            @php
                $user = auth()->user();
                $profilePhotoUrl = $user->profilePhotoUrl();
                $initials = strtoupper(substr($user->name ?? 'AD', 0, 2));
            @endphp
            <section class="overflow-hidden rounded-[18px] border border-[#EAEAEA] bg-white shadow-[0_1px_2px_rgba(17,17,17,0.04)]" aria-labelledby="profile-heading">
                    <div class="pointer-events-none absolute -right-10 -top-16 size-48 rounded-full bg-[#1A1A1A]/[0.03] blur-2xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-20 right-32 size-40 rounded-full bg-[#3B82F6]/[0.06] blur-2xl" aria-hidden="true"></div>

                <div class="grid gap-5 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-6">
                    <div class="grid content-start gap-4">
                        @if (session('status'))
                            <div class="flex items-start gap-2.5 rounded-xl border border-[#B7E4C7] bg-[#EAF7EF] px-4 py-3 text-[12px] font-medium text-[#237348]" role="status">
                                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="flex items-start gap-2.5 rounded-xl border border-[#F2D1CE] bg-[#FEF8F7] px-4 py-3 text-[12px] font-medium text-[#B93832]" role="alert">
                                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5m0 3h.01"/></svg>
                                <span>Periksa kembali data yang Anda isi.</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pengaturan.profile.update') }}" class="overflow-hidden rounded-2xl border border-[#EAEAEA] bg-white" aria-label="Informasi profil">
                            @csrf
                            @method('PUT')

                            <div class="border-b border-[#EAEAEA] p-3">
                                <div class="flex items-start gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#F4F4F3] text-[#3F3F3F]" aria-hidden="true">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                    </span>
                                    <div>
                                        <h3 class="text-[13px] font-semibold text-[#111111]">Informasi Akun</h3>
                                        <p class="mt-0.5 text-[11px] text-[#6B6B6B]">Nama dan email yang digunakan untuk masuk ke sistem.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-4 px-5 py-5 sm:grid-cols-2 sm:px-6">
                                <label class="grid content-start gap-1.5">
                                    <span class="text-[12px] font-medium text-[#3F3F3F]">Nama Pengguna</span>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#9A9A9A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                        <input name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="h-11 w-full rounded-xl border bg-[#FAFAFA] pl-10 pr-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:bg-white focus:ring-4 focus:ring-[#1A1A1A]/5 {{ $errors->has('name') ? 'border-[#D9453D]' : 'border-[#EAEAEA] focus:border-[#1A1A1A]' }}">
                                    </div>
                                    @error('name')
                                        <span class="text-[11px] text-[#B93832]" role="alert">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label class="grid content-start gap-1.5">
                                    <span class="text-[12px] font-medium text-[#3F3F3F]">Email</span>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#9A9A9A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
                                        <input name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="h-11 w-full rounded-xl border bg-[#FAFAFA] pl-10 pr-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:bg-white focus:ring-4 focus:ring-[#1A1A1A]/5 {{ $errors->has('email') ? 'border-[#D9453D]' : 'border-[#EAEAEA] focus:border-[#1A1A1A]' }}">
                                    </div>
                                    @error('email')
                                        <span class="text-[11px] text-[#B93832]" role="alert">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>

                            <div class="border-y border-[#EAEAEA] bg-[#FAFAFA]/60 px-5 py-4 sm:px-6">
                                <div class="flex items-start gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#F4F4F3] text-[#3F3F3F]" aria-hidden="true">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                                    </span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-[13px] font-semibold text-[#111111]">Keamanan Akun</h3>
                                            <span class="rounded-full bg-[#F4F4F3] px-2 py-0.5 text-[10px] font-medium text-[#6B6B6B]">Opsional</span>
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-[#6B6B6B]">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-4 px-5 py-5 sm:grid-cols-2 sm:px-6">
                                <label class="grid content-start gap-1.5">
                                    <span class="text-[12px] font-medium text-[#3F3F3F]">Password Baru</span>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#9A9A9A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                                        <input name="password" type="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" data-password-input class="h-11 w-full rounded-xl border bg-[#FAFAFA] pl-10 pr-11 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:bg-white focus:ring-4 focus:ring-[#1A1A1A]/5 {{ $errors->has('password') ? 'border-[#D9453D]' : 'border-[#EAEAEA] focus:border-[#1A1A1A]' }}">
                                        <button type="button" data-password-toggle class="absolute right-1.5 top-1/2 inline-flex size-8 -translate-y-1/2 items-center justify-center rounded-lg text-[#9A9A9A] transition hover:bg-[#F4F4F3] hover:text-[#1A1A1A]" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                            <svg data-eye class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <svg data-eye-off class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a13 13 0 0 1-3 3.7"/><path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/></svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="text-[11px] text-[#B93832]" role="alert">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label class="grid content-start gap-1.5">
                                    <span class="text-[12px] font-medium text-[#3F3F3F]">Konfirmasi Password Baru</span>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#9A9A9A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                                        <input name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi password baru" data-password-input class="h-11 w-full rounded-xl border border-[#EAEAEA] bg-[#FAFAFA] pl-10 pr-11 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A] focus:bg-white focus:ring-4 focus:ring-[#1A1A1A]/5">
                                        <button type="button" data-password-toggle class="absolute right-1.5 top-1/2 inline-flex size-8 -translate-y-1/2 items-center justify-center rounded-lg text-[#9A9A9A] transition hover:bg-[#F4F4F3] hover:text-[#1A1A1A]" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                            <svg data-eye class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <svg data-eye-off class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a13 13 0 0 1-3 3.7"/><path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/></svg>
                                        </button>
                                    </div>
                                </label>
                            </div>

                            <div class="flex flex-col-reverse gap-3 border-t border-[#EAEAEA] bg-[#FAFAFA]/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <p class="flex items-center gap-1.5 text-[11px] text-[#8A8A8A]">
                                    <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>
                                    Perubahan profil akan langsung tersimpan.
                                </p>
                                <div class="flex justify-end gap-2">
                                    <button type="reset" class="inline-flex h-10 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111]">
                                        Reset
                                    </button>
                                    <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-[#1A1A1A] px-5 text-[12px] font-medium text-white shadow-sm transition hover:bg-[#333333]">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <aside class="grid content-start gap-4" aria-label="Foto dan ringkasan profil">
                        <div class="rounded-2xl border border-[#EAEAEA] bg-white p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[13px] font-semibold text-[#111111]">Foto Profil</p>
                                <span class="rounded-full bg-[#F4F4F3] px-2 py-0.5 text-[10px] font-medium text-[#6B6B6B]">Maks. 2 MB</span>
                            </div>
                            <div class="mt-5 flex flex-col items-center text-center">
                                <div class="relative">
                                    <img data-photo-preview @if ($profilePhotoUrl) src="{{ $profilePhotoUrl }}" @endif alt="Foto profil {{ $user->name }}" class="size-28 rounded-full border-4 border-white bg-[#F4F4F3] object-cover shadow-[0_6px_20px_rgba(17,17,17,0.08)] {{ $profilePhotoUrl ? '' : 'hidden' }}">
                                    <span data-photo-fallback class="flex size-28 items-center justify-center rounded-full bg-gradient-to-br from-[#1A1A1A] to-[#3F3F3F] text-[28px] font-semibold tracking-wide text-white shadow-[0_6px_20px_rgba(17,17,17,0.12)] {{ $profilePhotoUrl ? 'hidden' : '' }}" aria-hidden="true">
                                        {{ $initials }}
                                    </span>
                                    <span class="absolute bottom-0 right-0 flex size-8 items-center justify-center rounded-full border-2 border-white bg-[#1A1A1A] text-white shadow-sm" aria-hidden="true">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l1.5-2h7L17 8h3v11H4Z"/><circle cx="12" cy="13" r="3.2"/></svg>
                                    </span>
                                </div>
                                <p class="mt-3 max-w-full truncate text-[13px] font-semibold text-[#111111]">{{ $user->name }}</p>
                                <p class="max-w-full truncate text-[11px] text-[#6B6B6B]">{{ $user->email }}</p>
                            </div>

                            @error('profile_photo')
                                <p class="mt-3 text-center text-[11px] text-[#B93832]" role="alert">{{ $message }}</p>
                            @enderror

                            <form method="POST" action="{{ route('pengaturan.profile.photo.update') }}" enctype="multipart/form-data" class="mt-5 grid gap-2.5" data-photo-form>
                                @csrf
                                @method('PUT')
                                <input id="profile-photo-input" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" required class="sr-only" data-photo-input>
                                <label for="profile-photo-input" class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#111111] transition hover:bg-[#F4F4F3]">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                                    {{ $profilePhotoUrl ? 'Ganti Foto Profil' : 'Unggah Foto Profil' }}
                                </label>
                                <p class="truncate text-center text-[11px] text-[#8A8A8A]" data-photo-filename>Belum ada file dipilih</p>
                                <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white transition hover:bg-[#333333]">
                                    Simpan Foto
                                </button>
                            </form>
                            <p class="mt-2 text-center text-[10px] leading-4 text-[#9A9A9A]">Format JPG, PNG, atau WEBP.</p>

                            @if ($profilePhotoUrl)
                                <form method="POST" action="{{ route('pengaturan.profile.photo.destroy') }}" class="mt-3 border-t border-[#EAEAEA] pt-3" onsubmit="return confirm('Hapus foto profil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-9 w-full items-center justify-center gap-2 rounded-full border border-[#F2D1CE] bg-white px-4 text-[12px] font-medium text-[#B93832] transition hover:bg-[#FBE3E1]">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m5 5v5m4-5v5"/></svg>
                                        Hapus Foto Profil
                                    </button>
                                </form>
                            @endif
                        </div>
                    </aside>
                </div>
            </section>

            <script>
                (() => {
                    const photoInput = document.querySelector('[data-photo-input]');
                    const photoPreview = document.querySelector('[data-photo-preview]');
                    const photoFallback = document.querySelector('[data-photo-fallback]');
                    const photoFilename = document.querySelector('[data-photo-filename]');

                    photoInput?.addEventListener('change', () => {
                        const file = photoInput.files?.[0];

                        if (!file) {
                            photoFilename.textContent = 'Belum ada file dipilih';
                            return;
                        }

                        photoFilename.textContent = file.name;

                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = (event) => {
                                photoPreview.src = event.target.result;
                                photoPreview.classList.remove('hidden');
                                photoFallback.classList.add('hidden');
                            };
                            reader.readAsDataURL(file);
                        }
                    });

                    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
                        button.addEventListener('click', () => {
                            const input = button.parentElement.querySelector('[data-password-input]');
                            const eye = button.querySelector('[data-eye]');
                            const eyeOff = button.querySelector('[data-eye-off]');
                            const show = input.type === 'password';

                            input.type = show ? 'text' : 'password';
                            eye.classList.toggle('hidden', show);
                            eyeOff.classList.toggle('hidden', !show);
                            button.setAttribute('aria-pressed', String(show));
                            button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                        });
                    });
                })();
            </script>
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
                        @if (session('status'))
                            <div class="rounded-[10px] border border-[#B7E4C7] bg-[#EAF7EF] px-4 py-3 text-[12px] font-medium text-[#237348]" role="status">
                                {{ session('status') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('pengaturan.pelanggan.destroy') }}" onsubmit="return confirm('Hapus pelanggan dengan IDPEL ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                IDPEL Pelanggan
                                <input name="id_pelanggan" type="text" value="{{ old('id_pelanggan') }}" placeholder="Masukkan IDPEL pelanggan" required class="h-10 rounded-[9px] border border-[#EAEAEA] px-3 text-[13px] text-[#111111] outline-none placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]">
                            </label>
                            <label class="mt-4 grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Konfirmasi Penghapusan
                                <input name="confirmation" type="text" value="{{ old('confirmation') }}" placeholder="Ketik HAPUS untuk konfirmasi" required class="h-10 rounded-[9px] border border-[#EAEAEA] px-3 text-[13px] text-[#111111] outline-none placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]">
                            </label>
                            @foreach (['id_pelanggan', 'confirmation'] as $field)
                                @error($field)
                                    <p class="mt-2 text-[11px] text-[#B93832]" role="alert">{{ $message }}</p>
                                @enderror
                            @endforeach
                            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-[11px] text-[#8A8A8A]">IDPEL dan konfirmasi wajib diisi.</p>
                                <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-[#D9453D] px-4 text-[12px] font-medium text-white transition hover:bg-[#B9342E]">
                                    Hapus Pelanggan
                                </button>
                            </div>
                        </form>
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
        @elseif ($currentSettingsTab === 'history')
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
                                <th class="px-4 py-3.5 font-medium">Sistem Operasi</th>
                                <th class="px-4 py-3.5 font-medium">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activityLogs as $activityLog)
                                <tr class="border-b border-[#EAEAEA] last:border-0">
                                    <td class="px-5 py-3.5 text-[#6B6B6B]">{{ $activityLog->created_at?->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $activityLog->user_name ?: 'Administrator' }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-full bg-[#F4F4F3] px-2.5 py-1 text-[11px] font-medium text-[#111111]">{{ $activityLog->action }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center rounded-full border border-[#EAEAEA] bg-white px-2.5 py-1 text-[11px] font-medium text-[#111111]">
                                            {{ $activityLog->operating_system ?: 'Tidak diketahui' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-[#6B6B6B]">
                                        {{ $activityLog->description }}
                                        @if ($activityLog->ip_address)
                                            <span class="ml-1 text-[10px] text-[#9A9A9A]">({{ $activityLog->ip_address }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <span class="mx-auto flex size-10 items-center justify-center rounded-full bg-[#F4F4F3] text-[#6B6B6B]" aria-hidden="true">
                                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        </span>
                                        <p class="mt-3 font-medium text-[#111111]">Belum ada aktivitas tercatat</p>
                                        <p class="mt-1 text-[11px] text-[#6B6B6B]">Aktivitas akan muncul setelah ada perubahan data atau akun.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>

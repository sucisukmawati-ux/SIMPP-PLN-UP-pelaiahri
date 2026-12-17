@props(['active' => 'dashboard'])

@php
    $settingsSubmenus = [
        'profile' => ['label' => 'Edit Profil', 'icon' => 'user'],
        'delete' => ['label' => 'Hapus Pelanggan', 'icon' => 'trash'],
        'status' => ['label' => 'Edit Status', 'icon' => 'toggle'],
        'history' => ['label' => 'Riwayat Log', 'icon' => 'history'],
    ];
    $notificationSubmenus = [
        ['label' => 'Template Pengiriman', 'href' => route('notifikasi.template'), 'route' => 'notifikasi.template', 'icon' => 'file-text'],
        ['label' => 'Status Pengiriman', 'href' => route('notifikasi.index'), 'route' => 'notifikasi.index', 'icon' => 'send'],
    ];
    $requestedSidebarSettingsTab = request()->query('tab', 'profile');
    $currentSidebarSettingsTab = is_string($requestedSidebarSettingsTab) && isset($settingsSubmenus[$requestedSidebarSettingsTab])
        ? $requestedSidebarSettingsTab
        : 'profile';

    $menus = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'icon' => 'layout-dashboard',
        ],
        [
            'key' => 'pelanggan',
            'label' => 'Pelanggan',
            'href' => Route::has('pelanggan.index') ? route('pelanggan.index') : '#pelanggan',
            'icon' => 'users',
        ],
        [
            'key' => 'notifikasi',
            'label' => 'Notifikasi',
            'href' => route('notifikasi.index'),
            'icon' => 'message-square',
        ],
        [
            'key' => 'pengaturan',
            'label' => 'Pengaturan',
            'href' => Route::has('pengaturan.index') ? route('pengaturan.index') : '#pengaturan',
            'icon' => 'settings',
        ],
    ];
@endphp

<aside
    data-mobile-sidebar
    data-sidebar
    class="fixed inset-y-3 left-3 z-50 flex w-[219px] -translate-x-[calc(100%+1.5rem)] flex-col rounded-[14px] border border-[#EAEAEA] bg-white transition-all duration-200 lg:inset-y-4 lg:left-4 lg:translate-x-0 print:hidden"
>
    {{-- Header: Nama Sistem & Tombol Ciutkan --}}
    <div class="flex h-16 items-center justify-between border-b border-[#EAEAEA] px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
            <img src="{{ asset('images/logo_login.png') }}" alt="Logo Login" class="h-8 w-9 shrink-0 object-contain">
            <span data-sidebar-text class="truncate text-[15px] font-semibold tracking-tight text-[#111111]">SMPPPLN</span>
        </a>

        <button
            type="button"
            data-sidebar-collapse
            class="hidden size-7 shrink-0 items-center justify-center rounded-lg text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111] lg:inline-flex"
            aria-label="Ciutkan sidebar"
            title="Ciutkan sidebar"
        >
            <svg data-collapse-icon class="size-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="3" rx="2"/>
                <path d="M9 3v18"/>
                <path d="m16 15-3-3 3-3"/>
            </svg>
        </button>

        <button
            type="button"
            data-sidebar-toggle
            class="inline-flex size-7 shrink-0 items-center justify-center rounded-lg text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111] lg:hidden"
            aria-label="Tutup menu"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigasi Utama (Hanya 4 Menu) --}}
    <nav class="flex-1 space-y-1 p-3" aria-label="Navigasi utama">
        @foreach ($menus as $menu)
            @php($isActive = $active === $menu['key'])
                @if ($menu['key'] === 'notifikasi')
                    <details @if ($isActive) open @endif class="group">
                        <summary
                            title="{{ $menu['label'] }}"
                            class="flex h-10 cursor-pointer list-none items-center gap-3 rounded-[10px] px-3 text-[13px] transition marker:hidden [&::-webkit-details-marker]:hidden {{ $isActive ? 'bg-[#F4F4F3] font-medium text-[#111111]' : 'text-[#6B6B6B] hover:bg-[#F4F4F3]/60 hover:text-[#111111]' }}"
                        >
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                            <span data-sidebar-text class="min-w-0 flex-1 truncate">{{ $menu['label'] }}</span>
                            <svg class="size-3.5 shrink-0 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div data-notification-submenu class="mt-1 grid gap-1 pl-3">
                            @foreach ($notificationSubmenus as $submenu)
                                @php($isCurrentNotificationPage = $isActive && Route::currentRouteName() === $submenu['route'])
                                <a
                                    href="{{ $submenu['href'] }}"
                                    title="{{ $submenu['label'] }}"
                                    @if ($isCurrentNotificationPage) aria-current="page" @endif
                                    class="group/submenu flex h-9 items-center gap-2.5 rounded-[9px] px-3 text-[12px] transition {{ $isCurrentNotificationPage ? 'bg-[#F4F4F3] font-medium text-[#111111]' : 'text-[#6B6B6B] hover:bg-[#F4F4F3]/60 hover:text-[#111111]' }}"
                                >
                                    @if ($submenu['icon'] === 'file-text')
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                    @else
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                                    @endif
                                    <span data-sidebar-text class="truncate">{{ $submenu['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </details>
                @elseif ($menu['key'] === 'pengaturan')
                    <details @if ($isActive) open @endif class="group">
                        <summary
                            title="{{ $menu['label'] }}"
                            class="flex h-10 cursor-pointer list-none items-center gap-3 rounded-[10px] px-3 text-[13px] transition marker:hidden [&::-webkit-details-marker]:hidden {{ $isActive ? 'bg-[#F4F4F3] font-medium text-[#111111]' : 'text-[#6B6B6B] hover:bg-[#F4F4F3]/60 hover:text-[#111111]' }}"
                        >
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <span data-sidebar-text class="min-w-0 flex-1 truncate">{{ $menu['label'] }}</span>
                            <svg class="size-3.5 shrink-0 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div data-settings-submenu class="mt-1 grid gap-1 pl-3">
                            @foreach ($settingsSubmenus as $settingsKey => $submenu)
                                @php($isCurrentSettingsTab = $isActive && $currentSidebarSettingsTab === $settingsKey)
                                <a
                                    href="{{ route('pengaturan.index', ['tab' => $settingsKey]) }}"
                                    title="{{ $submenu['label'] }}"
                                    @if ($isCurrentSettingsTab) aria-current="page" @endif
                                    class="group/submenu flex h-9 items-center gap-2.5 rounded-[9px] px-3 text-[12px] transition {{ $isCurrentSettingsTab ? 'bg-[#F4F4F3] font-medium text-[#111111]' : 'text-[#6B6B6B] hover:bg-[#F4F4F3]/60 hover:text-[#111111]' }}"
                                >
                                    @if ($submenu['icon'] === 'user')
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0z"/></svg>
                                    @elseif ($submenu['icon'] === 'trash')
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m5 5v5m4-5v5"/></svg>
                                    @elseif ($submenu['icon'] === 'toggle')
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="6"/><circle cx="15.5" cy="12" r="3" fill="currentColor"/></svg>
                                    @else
                                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>
                                    @endif
                                    <span data-sidebar-text class="truncate">{{ $submenu['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a
                        href="{{ $menu['href'] }}"
                        title="{{ $menu['label'] }}"
                        class="group flex h-10 items-center gap-3 rounded-[10px] px-3 text-[13px] transition {{ $isActive ? 'bg-[#F4F4F3] font-medium text-[#111111]' : 'text-[#6B6B6B] hover:bg-[#F4F4F3]/60 hover:text-[#111111]' }}"
                    >
                        @if ($menu['icon'] === 'layout-dashboard')
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="7" height="9" x="3" y="3" rx="1"/>
                                <rect width="7" height="5" x="14" y="3" rx="1"/>
                                <rect width="7" height="9" x="14" y="12" rx="1"/>
                                <rect width="7" height="5" x="3" y="16" rx="1"/>
                            </svg>
                        @elseif ($menu['icon'] === 'users')
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        @elseif ($menu['icon'] === 'message-square')
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        @endif
                        <span data-sidebar-text class="truncate">{{ $menu['label'] }}</span>
                    </a>
                @endif
        @endforeach
    </nav>

    {{-- Logout di bagian bawah sidebar --}}
    <div class="border-t border-[#EAEAEA] p-3">
        <div data-sidebar-text class="mb-2 flex items-center gap-2.5 px-2 py-1">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#F4F4F3] text-[11px] font-semibold uppercase text-[#111111]">
                {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-[13px] font-medium text-[#111111]">{{ ucfirst(auth()->user()->name ?? 'Admin') }}</p>
                <p class="truncate text-[11px] text-[#6B6B6B]">Administrator</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                title="Logout"
                class="flex h-10 w-full items-center gap-3 rounded-[10px] px-3 text-[13px] font-medium text-[#6B6B6B] transition hover:bg-[#FBE3E1] hover:text-[#D9453D]"
            >
                <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" x2="9" y1="12" y2="12"/>
                </svg>
                <span data-sidebar-text class="truncate">Logout</span>
            </button>
        </form>
    </div>
</aside>

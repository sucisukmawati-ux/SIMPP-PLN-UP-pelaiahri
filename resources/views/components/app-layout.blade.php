@props(['title' => 'Dashboard', 'active' => 'dashboard'])

<x-layouts.guest :title="$title . ' | SMPPPLN'">
    <div data-app-shell class="min-h-screen bg-[#F4F4F3] text-[#111111] print:bg-white">
        {{-- Backdrop mobile --}}
        <div
            data-sidebar-backdrop
            class="fixed inset-0 z-40 hidden bg-[#111111]/20 backdrop-blur-[1px] lg:hidden"
            aria-hidden="true"
        ></div>

        <x-sidebar :active="$active" />

        {{-- Topbar khusus mobile --}}
        <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-[#EAEAEA] bg-white px-6 lg:hidden print:hidden">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    data-sidebar-toggle
                    class="inline-flex size-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white text-[#111111]"
                    aria-label="Buka menu"
                    aria-expanded="false"
                >
                    <img src="{{ asset('../images/logo .png') }}" alt="Menu" class="h-4 w-4" />
                </button>
                <span class="text-[15px] font-semibold tracking-tight text-[#111111]">SMPPPLN</span>
            </div>

            <span class="rounded-full bg-[#F4F4F3] px-3 py-1 text-[12px] font-medium text-[#6B6B6B]">
                {{ ucfirst(auth()->user()->name ?? 'Admin') }}
            </span>
        </header>

        {{-- Konten Utama --}}
        <main data-main-content class="min-h-screen transition-[padding] duration-200 lg:pl-[245px] pr-[13px] print:min-h-0 print:pl-0">
            <div class="mx-auto max-w-[1350px] px-4 py-5 bg-white  sm:px-8 border border-[#EAEAEA] lg:px-4 lg:py-6 rounded-xl print:max-w-none print:p-0 mt-5">
                {{ $slot }}
            </div>
        </main>
    </div>
</x-layouts.guest>

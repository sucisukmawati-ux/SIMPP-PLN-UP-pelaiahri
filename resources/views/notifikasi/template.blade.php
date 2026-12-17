<x-app-layout title="Template Pengiriman" active="notifikasi">
    <div class="space-y-6">
        {{-- Header Konten --}}
        <div class="flex w-full flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
            <div>
                <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.02em] text-[#111111]">
                    Template Pengiriman
                </h1>
                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                    Templat pesan otomatis bulanan berurutan untuk seluruh pelanggan aktif, mengikuti siklus tagihan.
                </p>
            </div>

            <button
                type="button"
                data-template-create
                class="inline-flex cursor-pointer items-center justify-center rounded-full bg-[#5e5e5e] px-3 py-1.5 text-[12px] font-medium text-[#d7d7d7] transition hover:bg-[#4a4a4a]"
            >
                Tambah Notifikasi
            </button>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-[10px] border border-[#B7E4C7] bg-[#DDF5E6] px-4 py-3 text-[13px] text-[#176B37]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel Template Notifikasi --}}
        <section class="w-full overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAEAEA] px-6 py-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111111]">Daftar Template</h2>
                    <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Template notifikasi yang sudah dibuat, tampil berurutan berdasarkan urutan.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] table-fixed text-left text-[13px] [&_td]:align-middle [&_th]:align-middle">
                    <colgroup>
                        <col class="w-[9%]">
                        <col class="w-[17%]">
                        <col class="w-[11%]">
                        <col class="w-[18%]">
                        <col class="w-[27%]">
                        <col class="w-[10%]">
                        <col class="w-[8%]">
                    </colgroup>
                    <thead class="border-b border-[#EAEAEA] bg-[#F4F4F3]/60 text-[12px] font-medium text-[#6B6B6B]">
                        <tr>
                            <th class="px-6 py-3.5 text-center">Urutan</th>
                            <th class="px-4 py-3.5">Nama Template</th>
                            <th class="px-4 py-3.5">Jadwal</th>
                            <th class="px-4 py-3.5">Keterangan</th>
                            <th class="px-4 py-3.5">Isi Template</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAEAEA]">
                        @forelse ($templateNotifikasis as $template)
                            <tr class="transition hover:bg-[#F4F4F3]/40">
                                <td class="whitespace-nowrap px-6 py-3.5 text-center font-mono tabular-nums text-[#111111]">{{ $template->urutan }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#111111]">{{ $template->nama }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full bg-[#F4F4F3] px-2.5 py-1 text-[11px] font-medium text-[#6B6B6B]">{{ $template->jadwal }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-[#6B6B6B]">{{ $template->keterangan ?: '-' }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="line-clamp-2 leading-5 text-[#6B6B6B]" title="{{ $template->isi }}">{{ $template->isi }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-medium',
                                        'bg-emerald-50 text-emerald-700' => $template->aktif,
                                        'bg-slate-100 text-slate-700' => ! $template->aktif,
                                    ])>{{ $template->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end">
                                        <button
                                            type="button"
                                            data-template-detail
                                            data-id="{{ $template->id }}"
                                            data-update-url="{{ route('notifikasi.template.update', $template) }}"
                                            data-destroy-url="{{ route('notifikasi.template.destroy', $template) }}"
                                            class="inline-flex items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-3 py-1.5 text-[12px] font-medium text-[#111111] transition hover:bg-[#F4F4F3]"
                                        >
                                            Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-[13px] text-[#6B6B6B]">Belum ada template notifikasi. Klik “Tambah Notifikasi” untuk membuat template baru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($templateNotifikasis->hasPages())
                <div class="border-t border-[#EAEAEA] px-6 py-4">
                    {{ $templateNotifikasis->links() }}
                </div>
            @endif
        </section>
    </div>

    {{-- Modal Detail Template --}}
        <div data-template-detail-modal class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-labelledby="detail-template-title">
            <div class="absolute inset-0 bg-[#111111]/25 backdrop-blur-[2px]" data-detail-close aria-hidden="true"></div>

            <div class="relative flex min-h-full items-center justify-center p-4">
                <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-2xl flex-col overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#EAEAEA] px-4 py-3 sm:px-6 sm:py-4">
                        <div>
                            <h2 id="detail-template-title" class="text-[15px] font-semibold text-[#111111]">Detail Template</h2>
                            <p class="mt-0.5 text-[12px] text-[#6B6B6B]">Pratinjau bentuk isi pesan template notifikasi ini.</p>
                        </div>
                        <button
                            type="button"
                            data-detail-close
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-full text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111]"
                            aria-label="Tutup detail template"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="grid min-h-0 content-start gap-4 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">
                        <div class="grid items-center gap-3">
                            <div class="item-center mx-auto justify-center">
                                <p id="detail-template-nama" class="truncate text-[15px] font-semibold text-[#111111]">-</p>
                            </div>
                        </div>

                        <div class="grid items-start gap-5 sm:grid-cols-2">
                            <div class="grid content-start gap-4">
                                <dl class="grid content-start gap-y-3 text-[13px]">
                                    <div>
                                        <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Nama Template</dt>
                                        <dd id="detail-template-nama-info" class="mt-0.5 font-medium text-[#111111]">-</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Keterangan</dt>
                                        <dd id="detail-template-keterangan" class="mt-0.5 text-[#111111]">-</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Status</dt>
                                        <dd id="detail-template-status" class="mt-0.5 font-medium text-[#111111]">-</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Link / URL</dt>
                                        <dd class="mt-0.5">
                                            <a id="detail-template-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden break-all font-medium text-blue-700 hover:underline">-</a>
                                            <span id="detail-template-link-empty" class="text-[#A0A0A0]">Belum ada link</span>
                                        </dd>
                                    </div>
                                </dl>

                                <div class="grid content-start gap-2">
                                    <p class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Pratinjau Isi Pesan</p>
                                    <pre id="detail-template-isi" class="whitespace-pre-wrap rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3] p-4 font-sans text-[13px] leading-6 text-[#111111]">-</pre>
                                </div>
                            </div>

                            <div class="grid content-start gap-2">
                                <p class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Foto/Gambar</p>
                                <div class="overflow-hidden rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3]">
                                    <img id="detail-template-gambar" class="hidden max-h-80 w-full object-contain" alt="Foto template">
                                    <div id="detail-template-gambar-placeholder" class="flex h-56 flex-col items-center justify-center gap-2 px-4 text-center text-[#6B6B6B]">
                                        <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                        <p class="text-[12px] font-medium">Belum ada gambar</p>
                                        <p class="text-[11px] text-[#A0A0A0]">Template ini belum dilampiri foto/gambar.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2 border-t border-[#EAEAEA] px-4 py-3 sm:px-6">
                        <form id="detail-template-delete-form" method="POST" action="#">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex h-9 items-center justify-center rounded-full border border-[#FBE3E1] bg-white px-4 text-[12px] font-medium text-[#D9453D] transition hover:bg-[#FBE3E1]"
                            >
                                Hapus
                            </button>
                        </form>
                        <div class="ms-auto flex gap-2">
                            <button
                                type="button"
                                data-detail-close
                                class="inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3]"
                            >
                                Tutup
                            </button>
                            <button
                                type="button"
                                id="detail-template-edit"
                                class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white transition hover:bg-[#333333]"
                            >
                                Edit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Tambah/Edit Template --}}
        <div data-template-modal class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-labelledby="template-modal-title">
            <div class="absolute inset-0 bg-[#111111]/25 backdrop-blur-[2px]" data-template-close aria-hidden="true"></div>

            <div class="relative flex min-h-full items-center justify-center p-4">
                <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-2xl flex-col overflow-hidden rounded-[14px] border border-[#EAEAEA] bg-white">
                    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#EAEAEA] px-4 py-3 sm:px-6 sm:py-4">
                        <div>
                            <h2 id="template-modal-title" class="text-[15px] font-semibold text-[#111111]">Tambah Notifikasi</h2>
                        </div>
                        <button
                            type="button"
                            data-template-close
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-full text-[#6B6B6B] transition hover:bg-[#F4F4F3] hover:text-[#111111]"
                            aria-label="Tutup form template"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form id="template-form" method="POST" action="{{ route('notifikasi.template.store') }}" enctype="multipart/form-data" class="flex min-h-0 flex-col">
                        @csrf
                        <input type="hidden" name="_method" id="template-form-method" value="POST">

                        <div class="grid min-h-0 content-start gap-4 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">
                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Nama Template
                                <input
                                    type="text"
                                    name="nama"
                                    id="template-nama"
                                    required
                                    maxlength="100"
                                    value="{{ old('nama') }}"
                                    placeholder="cth. Pengingat Jatuh Tempo"
                                    class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                                >
                            </label>

                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Keterangan
                                <input
                                    type="text"
                                    name="keterangan"
                                    id="template-keterangan"
                                    maxlength="255"
                                    value="{{ old('keterangan') }}"
                                    placeholder="Kapan template ini dikirim"
                                    class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                                >
                            </label>

                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Link / URL <span class="font-normal text-[#A0A0A0]">(opsional)</span>
                                <input
                                    type="url"
                                    name="link_url"
                                    id="template-link-url"
                                    maxlength="2048"
                                    inputmode="url"
                                    value="{{ old('link_url') }}"
                                    placeholder="https://contoh.com/pembayaran-listrik"
                                    class="h-10 rounded-[9px] border border-[#EAEAEA] bg-white px-3 text-[13px] font-normal text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                                >
                            </label>

                            <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                Isi Template
                                <textarea
                                    name="isi"
                                    id="template-isi"
                                    required
                                    rows="10"
                                    placeholder="Assalamualaikum wr.wb kepada Yth. Bapak/Ibu {nama_pelanggan} ..."
                                    class="rounded-[9px] border border-[#EAEAEA] bg-white p-3 text-[13px] font-normal leading-6 text-[#111111] outline-none transition placeholder:text-[#A0A0A0] focus:border-[#1A1A1A]"
                                >{{ old('isi') }}</textarea>
                            </label>

                            <div class="grid gap-2">
                                <label class="grid gap-1.5 text-[12px] font-medium text-[#6B6B6B]">
                                    Gambar <span class="font-normal text-[#A0A0A0]">(opsional, JPG/PNG/WebP maks 2MB)</span>
                                    <input
                                        type="file"
                                        name="gambar"
                                        id="template-gambar"
                                        accept="image/*"
                                        class="h-10 w-full rounded-[9px] border border-[#EAEAEA] bg-white px-3 py-2 text-[13px] font-normal text-[#111111] outline-none transition focus:border-[#1A1A1A]"
                                    >
                                </label>

                                <img id="template-gambar-file-preview" class="hidden max-h-40 w-full rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3] object-contain" alt="Pratinjau gambar terpilih">

                                <div id="template-gambar-current-wrap" class="hidden gap-2">
                                    <p class="text-[11px] uppercase tracking-wide text-[#6B6B6B]">Gambar saat ini</p>
                                    <img id="template-gambar-preview" class="max-h-40 rounded-[10px] border border-[#EAEAEA] bg-[#F4F4F3] object-contain" alt="Gambar template saat ini">
                                    <label class="flex cursor-pointer items-center gap-2 text-[12px] font-medium text-[#D9453D]">
                                        <input type="checkbox" name="hapus_gambar" id="template-hapus-gambar" value="1" class="size-4 rounded accent-red-600">
                                        Hapus gambar saat ini
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EAEAEA] px-4 py-3 sm:px-6">
                            <button
                                type="button"
                                data-template-close
                                class="inline-flex h-9 items-center justify-center rounded-full border border-[#EAEAEA] bg-white px-4 text-[12px] font-medium text-[#6B6B6B] transition hover:bg-[#F4F4F3]"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                id="template-submit"
                                class="inline-flex h-9 items-center justify-center rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white transition hover:bg-[#333333]"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <script>
        const templatesById = @json($templateNotifikasis->getCollection()->keyBy('id'));
        const templateModal = document.querySelector('[data-template-modal]');
        const templateForm = document.getElementById('template-form');
        const templateMethod = document.getElementById('template-form-method');
        const templateTitle = document.getElementById('template-modal-title');
        const templateSubmit = document.getElementById('template-submit');
        const templateStoreUrl = @json(route('notifikasi.template.store'));
        const detailModal = document.querySelector('[data-template-detail-modal]');
        const detailDeleteForm = document.getElementById('detail-template-delete-form');
        let currentTemplate = null;
        let currentUpdateUrl = '';

        function openTemplateModal() {
            templateModal.classList.remove('hidden');
        }

        function closeTemplateModal() {
            templateModal.classList.add('hidden');
        }

        function openDetailModal() {
            detailModal.classList.remove('hidden');
        }

        function closeDetailModal() {
            detailModal.classList.add('hidden');
        }

        function resetTemplateGambarFilePreview() {
            const preview = document.getElementById('template-gambar-file-preview');
            preview.removeAttribute('src');
            preview.classList.add('hidden');
        }

        function fillTemplateForm(template, updateUrl) {
            templateForm.action = updateUrl;
            templateMethod.value = 'PUT';
            templateTitle.textContent = 'Edit Template';
            templateSubmit.textContent = 'Simpan Perubahan';
            document.getElementById('template-nama').value = template.nama ?? '';
            document.getElementById('template-keterangan').value = template.keterangan ?? '';
            document.getElementById('template-link-url').value = template.link_url ?? '';
            document.getElementById('template-isi').value = template.isi ?? '';

            const gambarWrap = document.getElementById('template-gambar-current-wrap');
            const gambarPreview = document.getElementById('template-gambar-preview');
            document.getElementById('template-gambar').value = '';
            document.getElementById('template-hapus-gambar').checked = false;
            resetTemplateGambarFilePreview();

            if (template.gambar_url) {
                gambarPreview.src = template.gambar_url;
                gambarWrap.classList.remove('hidden');
                gambarWrap.classList.add('grid');
            } else {
                gambarPreview.removeAttribute('src');
                gambarWrap.classList.add('hidden');
                gambarWrap.classList.remove('grid');
            }
        }

        function openCreateTemplate() {
            templateForm.reset();
            templateForm.action = templateStoreUrl;
            templateMethod.value = 'POST';
            templateTitle.textContent = 'Tambah Notifikasi';
            templateSubmit.textContent = 'Simpan';
            document.getElementById('template-gambar-current-wrap').classList.add('hidden');
            document.getElementById('template-gambar-current-wrap').classList.remove('grid');
            document.getElementById('template-gambar-preview').removeAttribute('src');
            resetTemplateGambarFilePreview();
            openTemplateModal();
        }

        document.querySelectorAll('[data-template-create]').forEach((button) => {
            button.addEventListener('click', openCreateTemplate);
        });

        document.querySelectorAll('[data-template-detail]').forEach((button) => {
            button.addEventListener('click', () => {
                const template = templatesById[button.dataset.id];

                if (!template) {
                    return;
                }

                currentTemplate = template;
                currentUpdateUrl = button.dataset.updateUrl;
                detailDeleteForm.action = button.dataset.destroyUrl;
                document.getElementById('detail-template-title').textContent = template.nama ?? 'Detail Template';
                document.getElementById('detail-template-nama').textContent = template.nama ?? '-';
                document.getElementById('detail-template-nama-info').textContent = template.nama ?? '-';
                document.getElementById('detail-template-status').textContent = template.aktif ? 'Aktif' : 'Nonaktif';
                document.getElementById('detail-template-keterangan').textContent = template.keterangan ?? '-';
                document.getElementById('detail-template-isi').textContent = template.isi && template.link_url
                    ? `${template.isi}\n\nLink: ${template.link_url}`
                    : (template.isi ?? '-');

                const detailLink = document.getElementById('detail-template-link');
                const detailLinkEmpty = document.getElementById('detail-template-link-empty');
                let linkValid = false;

                if (template.link_url) {
                    try {
                        const parsedLink = new URL(template.link_url);
                        linkValid = parsedLink.protocol === 'http:' || parsedLink.protocol === 'https:';
                    } catch {
                        linkValid = false;
                    }
                }

                if (linkValid) {
                    detailLink.href = template.link_url;
                    detailLink.textContent = template.link_url;
                    detailLink.classList.remove('hidden');
                    detailLinkEmpty.classList.add('hidden');
                } else {
                    detailLink.removeAttribute('href');
                    detailLink.textContent = '-';
                    detailLink.classList.add('hidden');
                    detailLinkEmpty.classList.remove('hidden');
                }

                const detailGambar = document.getElementById('detail-template-gambar');
                const detailGambarPlaceholder = document.getElementById('detail-template-gambar-placeholder');

                if (template.gambar_url) {
                    detailGambar.src = template.gambar_url;
                    detailGambar.classList.remove('hidden');
                    detailGambarPlaceholder.classList.add('hidden');
                } else {
                    detailGambar.removeAttribute('src');
                    detailGambar.classList.add('hidden');
                    detailGambarPlaceholder.classList.remove('hidden');
                }

                openDetailModal();
            });
        });

        document.getElementById('detail-template-edit').addEventListener('click', () => {
            if (!currentTemplate) {
                return;
            }

            closeDetailModal();
            fillTemplateForm(currentTemplate, currentUpdateUrl);
            openTemplateModal();
        });

        detailDeleteForm.addEventListener('submit', (event) => {
            if (!confirm(`Hapus template ${currentTemplate?.nama ?? ''}?`)) {
                event.preventDefault();
            }
        });

        document.querySelectorAll('[data-template-close]').forEach((element) => {
            element.addEventListener('click', closeTemplateModal);
        });

        document.querySelectorAll('[data-detail-close]').forEach((element) => {
            element.addEventListener('click', closeDetailModal);
        });

        document.getElementById('template-gambar').addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('template-gambar-file-preview');

            if (!file) {
                resetTemplateGambarFilePreview();
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeTemplateModal();
                closeDetailModal();
            }
        });

        if (@json($errors->any())) {
            openTemplateModal();
        }
    </script>
</x-app-layout>

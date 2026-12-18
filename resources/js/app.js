const sidebarElement = () => document.querySelector('[data-mobile-sidebar]');
const backdropElement = () => document.querySelector('[data-sidebar-backdrop]');
const mainContentElement = () => document.querySelector('[data-main-content]');

let paymentStatusToastTimer;
let sidebarOpen = false;
let notificationPollTimer;
let notificationActiveBatchId = null;
const COLLAPSE_STORAGE_KEY = 'smpppln.sidebar.collapsed';

function setSidebar(open) {
    const sidebar = sidebarElement();

    if (!sidebar) {
        return;
    }

    sidebarOpen = open;
    sidebar.classList.toggle('-translate-x-[calc(100%+1.5rem)]', !open);
    sidebar.classList.toggle('translate-x-0', open);
    backdropElement()?.classList.toggle('hidden', !open);

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.setAttribute('aria-expanded', String(open));
    });
}

function applySidebarCollapse(collapsed) {
    const sidebar = sidebarElement();
    const main = mainContentElement();

    if (!sidebar || !main) {
        return;
    }

    sidebar.classList.toggle('lg:w-[220px]', !collapsed);
    sidebar.classList.toggle('w-[220px]', !collapsed);
    sidebar.classList.toggle('lg:w-[72px]', collapsed);

    main.classList.toggle('lg:pl-[248px]', !collapsed);
    main.classList.toggle('lg:pl-[100px]', collapsed);

    sidebar.querySelectorAll('[data-sidebar-text]').forEach((el) => {
        el.classList.toggle('lg:hidden', collapsed);
    });

    sidebar.querySelectorAll('[data-settings-submenu]').forEach((submenu) => {
        submenu.classList.toggle('lg:hidden', collapsed);
    });

    const collapseIcon = sidebar.querySelector('[data-collapse-icon]');
    collapseIcon?.classList.toggle('rotate-180', collapsed);
}

function initSidebarCollapse() {
    try {
        const saved = localStorage.getItem(COLLAPSE_STORAGE_KEY);
        if (saved === '1') {
            applySidebarCollapse(true);
        }
    } catch {
        // Abaikan jika localStorage tidak tersedia
    }
}

function switchTab(targetName) {
    document.querySelectorAll('[data-tab-target]').forEach((btn) => {
        const isActive = btn.dataset.tabTarget === targetName;
        btn.setAttribute('aria-selected', String(isActive));
        btn.classList.toggle('bg-[#1A1A1A]', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('border-[#1A1A1A]', isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-[#6B6B6B]', !isActive);
        btn.classList.toggle('border-[#EAEAEA]', !isActive);
    });

    document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
        const isMatch = panel.dataset.tabPanel === targetName;
        panel.classList.toggle('hidden', !isMatch);
    });
}

function exportTable(trigger) {
    const table = document.getElementById(trigger.dataset.export);

    if (!table) {
        return;
    }

    const rows = [...table.querySelectorAll('tr')].map((row) =>
        [...row.querySelectorAll('th, td')]
            .map((cell) => {
                const text = cell.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""');

                return `"${text}"`;
            })
            .join(','),
    );

    const blob = new Blob(['\uFEFF' + rows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const stamp = new Date().toISOString().slice(0, 10);

    link.href = URL.createObjectURL(blob);
    link.download = `${trigger.dataset.filename ?? 'laporan'}-${stamp}.csv`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(link.href);
}

function applyPelangganFilters() {
    const searchInput = document.querySelector('[data-pelanggan-search]');
    const tarifSelect = document.querySelector('[data-pelanggan-tarif]');
    const rows = document.querySelectorAll('[data-pelanggan-row]');

    if (!rows.length) {
        return;
    }

    const keyword = (searchInput?.value ?? '').toLowerCase().trim();
    const tarif = tarifSelect?.value ?? 'semua';

    let visible = 0;

    rows.forEach((row) => {
        const matchKeyword = keyword === '' || row.innerText.toLowerCase().includes(keyword);
        const matchTarif = tarif === 'semua' || row.dataset.tarif === tarif;
        const show = matchKeyword && matchTarif;

        row.classList.toggle('hidden', !show);

        if (show) {
            visible += 1;
        }
    });

    document.querySelector('[data-pelanggan-empty]')?.classList.toggle('hidden', visible > 0);
}

function applyTagihanStatusFilter() {
    const statusFilter = document.querySelector('[data-tagihan-status]');
    const rows = document.querySelectorAll('[data-tagihan-row]');

    if (!rows.length) {
        return;
    }

    const selectedStatus = statusFilter?.value ?? 'semua';
    let visible = 0;

    rows.forEach((row) => {
        const matchesStatus = selectedStatus === 'semua' || row.dataset.statusPembayaran === selectedStatus;
        row.classList.toggle('hidden', !matchesStatus);

        if (matchesStatus) {
            visible += 1;
        }
    });

    document.querySelector('[data-tagihan-empty]')?.classList.toggle('hidden', visible > 0);
    const visibleCount = document.querySelector('[data-tagihan-visible-count]');
    if (visibleCount) {
        visibleCount.textContent = `${visible.toLocaleString('id-ID')} pelanggan ditampilkan`;
    }
}

function formatRupiah(value) {
    return 'Rp' + Number(value || 0).toLocaleString('id-ID');
}

function openDetail(trigger) {
    const source = trigger.closest('[data-pelanggan-row], [data-tagihan-row]');
    const modal = document.querySelector('[data-detail-modal]');

    if (!source || !modal) {
        return;
    }

    const data = source.dataset;
    modal.dataset.currentIdpel = data.idpel || '';
    const setText = (selector, value) => {
        const el = modal.querySelector(selector);
        if (el) {
            el.textContent = value;
        }
    };

    setText('[data-detail-nama]', data.nama || '-');
    setText('[data-detail-idpel]', data.idpel || '-');
    setText('[data-detail-alamat]', data.alamat || '-');
    setText('[data-detail-nomor-kwh]', data.nomorKwh || '-');
    setText('[data-detail-kddk]', data.kddk || '-');
    setText('[data-detail-tarifdaya]', [data.tarif, data.daya].filter(Boolean).join(' / ') || '-');
    setText('[data-detail-hp]', data.hp || '-');
    setText('[data-detail-total]', data.total === '' ? '-' : formatRupiah(data.total));
    setText('[data-detail-initial]', (data.nama || 'A').charAt(0).toUpperCase());

    const statusForm = modal.querySelector('[data-payment-status-form]');
    const statusSelect = modal.querySelector('[data-detail-status]');
    if (statusForm && data.statusUrl) {
        statusForm.action = data.statusUrl;
    }
    if (statusSelect) {
        statusSelect.value = data.statusPembayaran || 'Belum Bayar';
    }

    updateDetailMap(modal, data.lat, data.lng);

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function updateDetailMap(modal, latValue, lngValue) {
    const frame = modal.querySelector('[data-detail-map]');
    const link = modal.querySelector('[data-detail-map-link]');
    const coords = modal.querySelector('[data-detail-coords]');
    const lat = Number(latValue);
    const lng = Number(lngValue);
    const hasCoords = latValue !== '' && lngValue !== '' && Number.isFinite(lat) && Number.isFinite(lng);

    if (!hasCoords) {
        frame?.removeAttribute('src');
        if (coords) {
            coords.textContent = 'Belum tersedia';
        }
        link?.classList.add('hidden');

        return;
    }

    const delta = 0.004;
    const bbox = [lng - delta, lat - delta, lng + delta, lat + delta].join(',');

    if (frame) {
        frame.src = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat},${lng}`;
    }

    if (coords) {
        coords.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
    }

    if (link) {
        link.href = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=17/${lat}/${lng}`;
        link.classList.remove('hidden');
    }
}

function closeDetail() {
    document.querySelector('[data-detail-modal]')?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function showPaymentStatusToast(message, success) {
    const toast = document.querySelector('[data-payment-status-toast]');

    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.setAttribute('role', success ? 'status' : 'alert');
    toast.setAttribute('aria-live', success ? 'polite' : 'assertive');
    toast.classList.remove(
        'hidden',
        'border-emerald-200',
        'bg-emerald-50',
        'text-emerald-800',
        'border-red-200',
        'bg-red-50',
        'text-red-700',
    );
    toast.classList.add(
        success ? 'border-emerald-200' : 'border-red-200',
        success ? 'bg-emerald-50' : 'bg-red-50',
        success ? 'text-emerald-800' : 'text-red-700',
    );

    window.clearTimeout(paymentStatusToastTimer);
    paymentStatusToastTimer = window.setTimeout(() => {
        toast.classList.add('hidden');
    }, success ? 2000 : 5000);
}

async function savePaymentStatus(form) {
    const submitButton = form.querySelector('button[type="submit"]');
    const originalButtonText = submitButton?.textContent;

    if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        const contentType = response.headers.get('content-type') ?? '';

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('Sesi berakhir. Muat ulang halaman lalu coba kembali.');
            }

            if (response.status === 422 && contentType.includes('application/json')) {
                const result = await response.json();
                throw new Error(result.errors?.status_pembayaran?.[0] ?? result.message ?? 'Status pembayaran tidak valid.');
            }

            throw new Error('Status pembayaran gagal disimpan. Coba lagi.');
        }

        if (!contentType.includes('application/json')) {
            throw new Error(response.redirected
                ? 'Sesi login berakhir. Silakan masuk kembali.'
                : 'Respons server tidak valid. Muat ulang halaman lalu coba kembali.');
        }

        const result = await response.json();

        if (!result.status_pembayaran) {
            throw new Error('Server tidak mengembalikan status pembayaran yang tersimpan.');
        }

        const modal = form.closest('[data-detail-modal]');
        const statusSelect = form.querySelector('[data-detail-status]');
        const currentIdpel = modal?.dataset.currentIdpel;
        const statusClasses = {
            'Belum Bayar': ['bg-amber-50', 'text-amber-700'],
            'Belum Lunas': ['bg-rose-50', 'text-rose-700'],
            'Janji Bayar': ['bg-blue-50', 'text-blue-700'],
            'Sudah Lunas': ['bg-emerald-50', 'text-emerald-700'],
        };
        const allStatusClasses = Object.values(statusClasses).flat();

        if (statusSelect) {
            statusSelect.value = result.status_pembayaran;
        }

        document.querySelectorAll('[data-pelanggan-row], [data-tagihan-row]').forEach((row) => {
            if (row.dataset.idpel === currentIdpel) {
                row.dataset.statusPembayaran = result.status_pembayaran;

                const statusLabel = row.querySelector('[data-tagihan-status-label]');
                if (statusLabel) {
                    statusLabel.textContent = result.status_pembayaran;
                    statusLabel.classList.remove(...allStatusClasses);
                    statusLabel.classList.add(...(statusClasses[result.status_pembayaran] ?? ['bg-slate-100', 'text-slate-700']));
                }
            }
        });

        applyTagihanStatusFilter();
        showPaymentStatusToast(result.message ?? 'Status pembayaran berhasil diperbarui.', true);
    } catch (error) {
        const message = error instanceof Error ? error.message : 'Status pembayaran gagal disimpan.';
        showPaymentStatusToast(message, false);
    } finally {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
        }
    }
}

function getNotificationModal() {
    return document.querySelector('[data-notif-modal]');
}

function setNotificationError(message) {
    const errorBox = getNotificationModal()?.querySelector('[data-notif-error]');

    if (!errorBox) {
        return;
    }

    if (message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
    } else {
        errorBox.textContent = '';
        errorBox.classList.add('hidden');
    }
}

function updateNotificationCount() {
    const modal = getNotificationModal();

    if (!modal) {
        return;
    }

    let total = 0;
    modal.querySelectorAll('[data-notif-status]:checked').forEach((checkbox) => {
        total += Number(checkbox.dataset.count || 0);
    });

    const label = modal.querySelector('[data-notif-count]');

    if (label) {
        label.textContent = `Akan dikirim ke ${total.toLocaleString('id-ID')} pelanggan`;
    }
}

function setNotificationSending(sending) {
    const modal = getNotificationModal();

    if (!modal) {
        return;
    }

    modal.dataset.sending = sending ? '1' : '0';

    const submitButton = modal.querySelector('[data-notif-submit]');
    const spinner = modal.querySelector('[data-notif-spinner]');

    if (submitButton) {
        submitButton.disabled = sending;
    }

    if (spinner) {
        spinner.classList.toggle('hidden', !sending);
    }
}

function resetNotificationSubmitLabel() {
    const label = getNotificationModal()?.querySelector('[data-notif-submit-label]');

    if (label) {
        label.textContent = 'Kirim Notifikasi Sekarang';
    }
}

function renderNotificationBatch(batch) {
    const modal = getNotificationModal();

    if (!modal || !batch) {
        return;
    }

    const processed = Number(batch.processed || 0);
    const total = Number(batch.total || 0);
    const successCount = Number(batch.berhasil || 0);
    const failedCount = Number(batch.gagal || 0);

    const progressWrap = modal.querySelector('[data-notif-progress-wrap]');
    const progressText = modal.querySelector('[data-notif-progress-text]');
    const progressBar = modal.querySelector('[data-notif-progress-bar]');
    const submitLabel = modal.querySelector('[data-notif-submit-label]');

    progressWrap?.classList.remove('hidden');

    if (progressText) {
        progressText.textContent = `${processed}/${total}`;
    }

    if (progressBar) {
        progressBar.style.width = total > 0 ? `${Math.min(100, Math.round((processed / total) * 100))}%` : '0%';
    }

    if (!batch.is_complete) {
        setNotificationSending(true);

        if (submitLabel) {
            submitLabel.textContent = `Mengirim... ${processed}/${total}`;
        }

        return;
    }

    setNotificationSending(false);
    resetNotificationSubmitLabel();

    const resultBox = modal.querySelector('[data-notif-result]');
    const message = modal.querySelector('[data-notif-result-message]');
    const failuresWrap = modal.querySelector('[data-notif-failures-wrap]');
    const failuresList = modal.querySelector('[data-notif-failures]');
    const retryButton = modal.querySelector('[data-notif-retry]');

    if (!resultBox || !message) {
        return;
    }

    resultBox.classList.remove(
        'hidden',
        'border-emerald-200',
        'bg-emerald-50',
        'text-emerald-800',
        'border-rose-200',
        'bg-rose-50',
        'text-rose-700',
    );

    if (failedCount === 0) {
        resultBox.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
        message.textContent = 'Semua notifikasi terkirim';
        failuresWrap?.classList.add('hidden');
        retryButton?.classList.add('hidden');

        if (failuresList) {
            failuresList.innerHTML = '';
        }

        return;
    }

    resultBox.classList.add('border-rose-200', 'bg-rose-50', 'text-rose-700');
    message.textContent = `${failedCount.toLocaleString('id-ID')} notifikasi gagal dikirim (${successCount.toLocaleString('id-ID')} berhasil).`;

    if (failuresList) {
        failuresList.innerHTML = '';

        (batch.failures || []).forEach((failure) => {
            const item = document.createElement('li');
            const identity = [failure.nama || '-', failure.pelanggan_id].filter(Boolean).join(' · ');
            const phone = failure.nomor_telepon ? ` (${failure.nomor_telepon})` : '';
            item.className = 'rounded-md bg-white/70 px-2 py-1';
            item.textContent = `${identity}${phone}: ${failure.alasan || 'Gagal dikirim.'}`;
            failuresList.appendChild(item);
        });
    }

    failuresWrap?.classList.remove('hidden');
    retryButton?.classList.remove('hidden');
}

function stopNotificationPolling() {
    if (notificationPollTimer) {
        window.clearTimeout(notificationPollTimer);
        notificationPollTimer = null;
    }
}

function startNotificationPolling(batchId) {
    stopNotificationPolling();
    notificationActiveBatchId = batchId;

    const modal = getNotificationModal();
    const progressUrlTemplate = modal?.dataset.progressUrl || '';

    if (!progressUrlTemplate) {
        return;
    }

    const progressUrl = progressUrlTemplate.replace('__BATCH__', encodeURIComponent(batchId));

    const poll = async () => {
        try {
            const response = await fetch(progressUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Gagal memuat progres pengiriman.');
            }

            const result = await response.json();
            const batch = result.batch;

            if (!batch) {
                throw new Error('Respons progres pengiriman tidak valid.');
            }

            notificationActiveBatchId = batch.id;

            if (batch.is_complete) {
                stopNotificationPolling();
                renderNotificationBatch(batch);

                return;
            }

            renderNotificationBatch(batch);
            notificationPollTimer = window.setTimeout(poll, 1000);
        } catch (error) {
            stopNotificationPolling();
            setNotificationSending(false);
            resetNotificationSubmitLabel();
            setNotificationError(error instanceof Error ? error.message : 'Gagal memuat progres pengiriman.');
        }
    };

    poll();
}

function extractNotificationError(result, fallback) {
    if (result?.errors) {
        const firstError = Object.values(result.errors)[0];

        if (Array.isArray(firstError) && firstError[0]) {
            return firstError[0];
        }
    }

    return result?.message || fallback;
}

async function submitNotificationForm(form) {
    const modal = getNotificationModal();

    if (!modal) {
        return;
    }

    setNotificationError('');
    modal.querySelector('[data-notif-result]')?.classList.add('hidden');
    modal.querySelector('[data-notif-progress-wrap]')?.classList.remove('hidden');

    const progressText = modal.querySelector('[data-notif-progress-text]');
    const progressBar = modal.querySelector('[data-notif-progress-bar]');
    const submitLabel = modal.querySelector('[data-notif-submit-label]');

    if (progressText) {
        progressText.textContent = '0/0';
    }
    if (progressBar) {
        progressBar.style.width = '0%';
    }
    if (submitLabel) {
        submitLabel.textContent = 'Mengirim... 0/0';
    }

    setNotificationSending(true);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        const contentType = response.headers.get('content-type') ?? '';

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('Sesi berakhir. Muat ulang halaman lalu coba kembali.');
            }

            if (contentType.includes('application/json')) {
                const result = await response.json();
                throw new Error(extractNotificationError(result, 'Pengiriman notifikasi gagal dimulai.'));
            }

            throw new Error('Pengiriman notifikasi gagal dimulai.');
        }

        const result = await response.json();
        const batch = result.batch;

        if (!batch) {
            throw new Error('Respons server tidak valid.');
        }

        notificationActiveBatchId = batch.id;
        renderNotificationBatch(batch);

        if (!batch.is_complete) {
            startNotificationPolling(batch.id);
        }
    } catch (error) {
        stopNotificationPolling();
        setNotificationSending(false);
        resetNotificationSubmitLabel();
        modal.querySelector('[data-notif-progress-wrap]')?.classList.add('hidden');
        setNotificationError(error instanceof Error ? error.message : 'Pengiriman notifikasi gagal dimulai.');
    }
}

async function retryNotificationFailed() {
    const modal = getNotificationModal();
    const form = modal?.querySelector('[data-notif-form]');

    if (!modal || !form || !notificationActiveBatchId) {
        return;
    }

    setNotificationError('');
    modal.querySelector('[data-notif-result]')?.classList.add('hidden');
    modal.querySelector('[data-notif-progress-wrap]')?.classList.remove('hidden');

    const submitLabel = modal.querySelector('[data-notif-submit-label]');

    if (submitLabel) {
        submitLabel.textContent = 'Mengirim ulang...';
    }

    setNotificationSending(true);

    try {
        const retryUrl = (modal.dataset.retryUrl || '').replace(
            '__BATCH__',
            encodeURIComponent(notificationActiveBatchId),
        );
        const response = await fetch(retryUrl, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        const contentType = response.headers.get('content-type') ?? '';

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('Sesi berakhir. Muat ulang halaman lalu coba kembali.');
            }

            if (contentType.includes('application/json')) {
                const result = await response.json();
                throw new Error(extractNotificationError(result, 'Pengiriman ulang gagal dimulai.'));
            }

            throw new Error('Pengiriman ulang gagal dimulai.');
        }

        const result = await response.json();
        const batch = result.batch;

        if (!batch) {
            throw new Error('Respons server tidak valid.');
        }

        renderNotificationBatch(batch);

        if (!batch.is_complete) {
            startNotificationPolling(batch.id);
        }
    } catch (error) {
        stopNotificationPolling();
        setNotificationSending(false);
        resetNotificationSubmitLabel();
        modal.querySelector('[data-notif-progress-wrap]')?.classList.add('hidden');
        setNotificationError(error instanceof Error ? error.message : 'Pengiriman ulang gagal dimulai.');
    }
}

function openNotificationModal() {
    const modal = getNotificationModal();

    if (!modal) {
        return;
    }

    stopNotificationPolling();
    notificationActiveBatchId = null;
    modal.querySelector('[data-notif-form]')?.reset();
    setNotificationError('');
    modal.querySelector('[data-notif-progress-wrap]')?.classList.add('hidden');
    modal.querySelector('[data-notif-result]')?.classList.add('hidden');
    setNotificationSending(false);
    resetNotificationSubmitLabel();
    updateNotificationCount();
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeNotificationModal() {
    const modal = getNotificationModal();

    if (!modal || modal.dataset.sending === '1') {
        return;
    }

    stopNotificationPolling();
    modal.classList.add('hidden');

    if (!document.querySelector('[data-detail-modal]') || document.querySelector('[data-detail-modal]')?.classList.contains('hidden')) {
        document.body.classList.remove('overflow-hidden');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebarCollapse();
});

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-sidebar-toggle]')) {
        setSidebar(!sidebarOpen);

        return;
    }

    if (event.target.closest('[data-sidebar-backdrop]')) {
        setSidebar(false);

        return;
    }

    if (event.target.closest('[data-sidebar-collapse]')) {
        const sidebar = sidebarElement();
        const isCurrentlyCollapsed = sidebar?.classList.contains('lg:w-[72px]') ?? false;
        const nextState = !isCurrentlyCollapsed;
        applySidebarCollapse(nextState);
        try {
            localStorage.setItem(COLLAPSE_STORAGE_KEY, nextState ? '1' : '0');
        } catch {
            // Abaikan
        }

        return;
    }

    const tabTrigger = event.target.closest('[data-tab-target]');
    if (tabTrigger) {
        switchTab(tabTrigger.dataset.tabTarget);

        return;
    }

    const filterPill = event.target.closest('[data-filter-pill]');
    if (filterPill) {
        const group = filterPill.closest('[data-filter-group]');
        group?.querySelectorAll('[data-filter-pill]').forEach((pill) => {
            const active = pill === filterPill;
            pill.classList.toggle('bg-[#1A1A1A]', active);
            pill.classList.toggle('text-white', active);
            pill.classList.toggle('border-[#1A1A1A]', active);
            pill.classList.toggle('bg-white', !active);
            pill.classList.toggle('text-[#6B6B6B]', !active);
            pill.classList.toggle('border-[#EAEAEA]', !active);
        });

        return;
    }

    if (event.target.closest('[data-notif-open]')) {
        openNotificationModal();

        return;
    }

    if (event.target.closest('[data-notif-close]')) {
        closeNotificationModal();

        return;
    }

    if (event.target.closest('[data-notif-retry]')) {
        retryNotificationFailed();

        return;
    }

    const detailTrigger = event.target.closest('[data-detail-open]');
    if (detailTrigger) {
        openDetail(detailTrigger);

        return;
    }

    if (event.target.closest('[data-detail-close]')) {
        closeDetail();

        return;
    }

    if (event.target.closest('[data-print]')) {
        window.print();

        return;
    }

    const exportTrigger = event.target.closest('[data-export]');
    if (exportTrigger) {
        exportTable(exportTrigger);
    }
});

document.addEventListener('submit', (event) => {
    const notifForm = event.target.closest('[data-notif-form]');

    if (notifForm) {
        event.preventDefault();
        submitNotificationForm(notifForm);

        return;
    }

    const form = event.target.closest('[data-payment-status-form]');

    if (!form) {
        return;
    }

    event.preventDefault();
    savePaymentStatus(form);
});

document.addEventListener('input', (event) => {
    if (event.target.closest('[data-pelanggan-search]')) {
        applyPelangganFilters();
    }
});

document.addEventListener('change', (event) => {
    if (event.target.closest('[data-pelanggan-tarif]')) {
        applyPelangganFilters();

        return;
    }

    if (event.target.closest('[data-tagihan-status]')) {
        applyTagihanStatusFilter();

        return;
    }

    if (event.target.closest('[data-notif-status]')) {
        updateNotificationCount();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebarOpen) {
        setSidebar(false);
    }

    if (event.key === 'Escape' && !document.querySelector('[data-notif-modal]')?.classList.contains('hidden')) {
        closeNotificationModal();

        return;
    }

    if (event.key === 'Escape' && !document.querySelector('[data-detail-modal]')?.classList.contains('hidden')) {
        closeDetail();
    }
});

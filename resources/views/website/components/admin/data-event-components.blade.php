<style>
    .zz-role-option {
        background-color: #ffffff;
        color: #111111;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .zz-role-option:hover,
    .zz-role-option:focus,
    .zz-role-option.active {
        background-color: #111111 !important;
        color: #ffffff !important;
    }

    .zz-table-scroll {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -ms-overflow-style: none;
        scrollbar-width: none;
        cursor: grab;
    }

    .zz-table-scroll:active {
        cursor: grabbing;
    }

    .zz-table-scroll::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }

    #eventsDataTable {
        min-width: 1400px;
        width: 100%;
        border-collapse: collapse;
    }

    #eventsDataTable th,
    #eventsDataTable td {
        white-space: nowrap;
        vertical-align: middle;
        padding: 13px 16px;
    }

    .zz-event-desc-cell {
        max-width: 320px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .zz-event-thumb {
        width: 56px;
        height: 40px;
        object-fit: cover;
        border: 1px solid #111111;
        display: inline-block;
    }

    .zz-event-thumb-empty {
        width: 56px;
        height: 40px;
        border: 1px solid #111111;
        background: #ffffff;
        color: #111111;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    #zzGlobalToastContainer {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 360px;
        width: calc(100% - 40px);
        pointer-events: none;
    }

    .zz-toast-card {
        pointer-events: auto;
        background: #ffffff;
        border: 2px solid #111111;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
        padding: 14px 16px;
        animation: zzToastIn 0.25s ease forwards;
    }

    @keyframes zzToastIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="container-fluid px-0">
    {{-- Header Halaman Data Event --}}
    <div class="p-4 border border-dark bg-white mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="category-badge mb-2 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 11px;">
                    Announcement & Promo Control
                </span>
                <h1 class="fw-bold text-uppercase font-black-ops my-1 text-dark" style="font-size: 2.5rem; line-height: 1.05; letter-spacing: -1px;">
                    DATA EVENT
                </h1>
                <p class="text-secondary font-montserrat small mb-0">
                    Atur pesan pengumuman, banner gambar, promo, atau info event yang tampil di halaman utama user. Aktifkan atau matikan tayang kapan saja dengan satu klik (maksimal 1 event aktif).
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.events.export-pdf') }}" class="btn btn-outline-dark rounded-0 px-3 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
                </a>
                <button type="button" onclick="openCreateEventModal()" class="btn btn-dark rounded-0 px-4 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-plus me-2"></i> Buat Event Baru
                </button>
            </div>
        </div>
    </div>

    {{-- 3 Kartu Statistik Event --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Total Pengumuman</span>
                    <span id="statTotalEvents" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $events->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Seluruh data event & promo</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-bullhorn fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Status Aktif (ON)</span>
                    <span id="statActiveEvents" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $events->where('is_active', true)->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Sedang tayang di halaman user</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-eye fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Status Nonaktif (OFF)</span>
                    <span id="statInactiveEvents" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $events->where('is_active', false)->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Disembunyikan / arsip</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-eye-slash fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter, Pencarian & Tabel Data Event --}}
    <div class="p-4 border border-dark bg-white">
        <div class="row g-3 align-items-center border-bottom border-dark pb-3 mb-3">
            <div class="col-md-5">
                <h2 class="h6 font-press-start text-uppercase fw-bold m-0" style="font-size: 0.9rem;">
                    DAFTAR ANNOUNCEMENT
                </h2>
                <span class="font-oswald text-uppercase text-muted small">Klik tombol status untuk menghidupkan / mematikan tayang</span>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-dark text-white border-dark rounded-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text"
                           id="eventSearchInput"
                           onkeyup="filterEventsTable()"
                           class="form-control rounded-0 border-dark font-montserrat small"
                           placeholder="Cari badge, judul, atau isi pesan...">
                </div>
            </div>

            {{-- Custom Dropdown Filter Status (Hover Hitam) --}}
            <div class="col-md-3">
                <input type="hidden" id="eventStatusFilter" value="all">
                <div class="dropdown w-100">
                    <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                            type="button"
                            id="eventStatusFilterBtn"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span id="eventStatusFilterLabel">Semua Status</span>
                    </button>
                    <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="eventStatusFilterBtn">
                        <li>
                            <button type="button" onclick="selectEventStatusFilter('all', 'Semua Status', this)" class="dropdown-item zz-role-option zz-filter-event-status active rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Semua Status
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="selectEventStatusFilter('1', 'Status: Aktif (ON)', this)" class="dropdown-item zz-role-option zz-filter-event-status rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Status: Aktif (ON)
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="selectEventStatusFilter('0', 'Status: Nonaktif (OFF)', this)" class="dropdown-item zz-role-option zz-filter-event-status rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Status: Nonaktif (OFF)
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Tabel Memanjang Horizontal Tanpa Scrollbar Terlihat --}}
        <div class="zz-table-scroll" id="eventsTableScrollWrapper">
            <table class="table table-bordered border-dark align-middle mb-0" id="eventsDataTable">
                <thead class="table-dark font-oswald text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th class="text-center" style="width: 95px;">Banner</th>
                        <th class="text-center" style="width: 150px;">Badge</th>
                        <th style="min-width: 230px;">Judul Pesan</th>
                        <th style="min-width: 310px;">Deskripsi Pengumuman</th>
                        <th style="min-width: 180px;">Tombol & Link</th>
                        <th class="text-center" style="width: 165px;">Status Tayang</th>
                        <th class="text-center" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="eventsTableBody" class="font-montserrat" style="font-size: 13px;">
                    @forelse($events as $index => $ev)
                        @php
                            $resolvedEventImg = null;
                            if ($ev->image) {
                                if (\Illuminate\Support\Str::startsWith($ev->image, ['http://', 'https://'])) {
                                    $resolvedEventImg = $ev->image;
                                } elseif (file_exists(public_path(ltrim($ev->image, '/')))) {
                                    $resolvedEventImg = asset(ltrim($ev->image, '/'));
                                } else {
                                    $resolvedEventImg = asset('storage/' . ltrim($ev->image, '/'));
                                }
                            }
                            $evPayload = $ev->toArray();
                            $evPayload['image_url'] = $resolvedEventImg;
                        @endphp
                        <tr id="event-row-{{ $ev->id }}"
                            data-filtered="1"
                            data-badge="{{ strtolower($ev->badge) }}"
                            data-title="{{ strtolower($ev->title) }}"
                            data-desc="{{ strtolower($ev->description) }}"
                            data-status="{{ $ev->is_active ? '1' : '0' }}">
                            <td class="text-center font-oswald fw-bold event-row-number">{{ $index + 1 }}</td>
                            <td class="text-center">
                                @if($resolvedEventImg)
                                    <img src="{{ $resolvedEventImg }}" alt="{{ $ev->title }}" class="zz-event-thumb">
                                @else
                                    <span class="zz-event-thumb-empty" title="Belum ada gambar">
                                        <i class="fa-solid fa-image small"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 1px;">
                                    {{ $ev->badge }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">{{ $ev->title }}</td>
                            <td class="text-secondary zz-event-desc-cell" title="{{ $ev->description }}">{{ $ev->description }}</td>
                            <td class="font-oswald small text-dark">
                                @if($ev->button_text)
                                    <span class="fw-bold">{{ $ev->button_text }}</span>
                                    <span class="text-muted">({{ $ev->button_link ?: '#' }})</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($ev->is_active)
                                    <button type="button"
                                            onclick="toggleEventStatus({{ $ev->id }})"
                                            class="btn btn-dark btn-sm rounded-0 px-3 py-1 font-oswald text-uppercase fw-semibold"
                                            title="Klik untuk mematikan pengumuman">
                                        <i class="fa-solid fa-toggle-on me-1"></i> Aktif (ON)
                                    </button>
                                @else
                                    <button type="button"
                                            onclick="toggleEventStatus({{ $ev->id }})"
                                            class="btn btn-outline-dark btn-sm rounded-0 px-3 py-1 font-oswald text-uppercase fw-semibold"
                                            title="Klik untuk mengaktifkan pengumuman">
                                        <i class="fa-solid fa-toggle-off me-1"></i> Mati (OFF)
                                    </button>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            data-event="{{ json_encode($evPayload) }}"
                                            onclick="openEditEventModal(this)"
                                            class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                            title="Edit Event">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>

                                    <button type="button"
                                            onclick="openDeleteEventModal({{ $ev->id }}, '{{ addslashes($ev->title) }}')"
                                            class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                            title="Hapus Event">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyEventsRow">
                            <td colspan="8" class="text-center text-muted py-4">Belum ada pengumuman / event. Klik "Buat Event Baru" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Bar Hitam-Putih --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top border-dark">
            <span id="eventPaginationInfo" class="font-oswald text-uppercase small text-muted fw-semibold">
                Menampilkan 0 data
            </span>
            <div id="eventPaginationControls" class="d-inline-flex flex-wrap gap-1"></div>
        </div>
    </div>
</div>

{{-- Include 3 Modal Terpisah ke Root Body --}}
@push('modals')
    @include('website.components.admin.modal.CREATE-DE')
    @include('website.components.admin.modal.UPDATE-DE')
    @include('website.components.admin.modal.DELETE-DE')
@endpush

<script>
    let eventCurrentPage = 1;
    const eventsPerPage = 5;

    document.addEventListener('DOMContentLoaded', function () {
        renderEventPagination();

        const scrollWrap = document.getElementById('eventsTableScrollWrapper');
        if (!scrollWrap) return;

        let isDown = false;
        let startX;
        let scrollLeft;

        scrollWrap.addEventListener('mousedown', (e) => {
            if (e.target.closest('button, a, input')) return;
            isDown = true;
            startX = e.pageX - scrollWrap.offsetLeft;
            scrollLeft = scrollWrap.scrollLeft;
        });

        scrollWrap.addEventListener('mouseleave', () => { isDown = false; });
        scrollWrap.addEventListener('mouseup', () => { isDown = false; });

        scrollWrap.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - scrollWrap.offsetLeft;
            const walk = (x - startX) * 1.5;
            scrollWrap.scrollLeft = scrollLeft - walk;
        });

        scrollWrap.addEventListener('wheel', (e) => {
            if (e.shiftKey || Math.abs(e.deltaX) > 0) {
                e.preventDefault();
                scrollWrap.scrollLeft += (e.deltaY || e.deltaX);
            }
        }, { passive: false });
    });

    function getEventCsrf() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }

    function showZzModal(modalId) {
        const el = document.getElementById(modalId);
        if (!el) return;

        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
        } else {
            let trigger = document.getElementById('zz-temp-modal-trigger');
            if (!trigger) {
                trigger = document.createElement('button');
                trigger.id = 'zz-temp-modal-trigger';
                trigger.type = 'button';
                trigger.className = 'd-none';
                trigger.setAttribute('data-bs-toggle', 'modal');
                document.body.appendChild(trigger);
            }
            trigger.setAttribute('data-bs-target', '#' + modalId);
            trigger.click();
        }
    }

    function hideZzModal(modalId) {
        const el = document.getElementById(modalId);
        if (!el) return;

        if (window.bootstrap && window.bootstrap.Modal) {
            const instance = window.bootstrap.Modal.getInstance(el);
            if (instance) instance.hide();
        } else {
            const closeBtn = el.querySelector('[data-bs-dismiss="modal"]');
            if (closeBtn) closeBtn.click();
        }
    }

    function showZzToast(title, subtitle, isError = false) {
        let container = document.getElementById('zzGlobalToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'zzGlobalToastContainer';
            container.setAttribute('aria-live', 'polite');
            document.body.appendChild(container);
        }

        const toastEl = document.createElement('div');
        toastEl.setAttribute('data-toast', '');
        toastEl.setAttribute('role', 'status');
        toastEl.className = 'zz-toast-card';

        const badgeStyle = isError
            ? 'background-color: #ffffff; color: #111111; border: 1px solid #111111;'
            : 'background-color: #111111; color: #ffffff; border: 1px solid #111111;';

        const iconClass = isError ? 'fa-xmark' : 'fa-check';

        toastEl.innerHTML = `
            <div class="d-flex align-items-start gap-3">
                <span class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; ${badgeStyle}">
                    <i class="fa-solid ${iconClass}"></i>
                </span>
                <div class="flex-grow-1 min-w-0">
                    <p class="font-oswald text-uppercase fw-bold text-dark mb-0" style="font-size: 13px; letter-spacing: 0.5px;">${title}</p>
                    <p class="font-montserrat text-secondary mb-0 mt-1" style="font-size: 12px;">${subtitle}</p>
                </div>
                <button type="button" data-dismiss class="btn btn-sm p-0 border-0 text-dark" aria-label="Dismiss">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        `;

        toastEl.querySelector('[data-dismiss]').addEventListener('click', () => toastEl.remove());
        container.appendChild(toastEl);

        setTimeout(() => {
            if (toastEl.parentElement) toastEl.remove();
        }, 4000);
    }

    function previewEventImage(inputEl, boxId, imgId) {
        const box = document.getElementById(boxId);
        const img = document.getElementById(imgId);
        if (!box || !img) return;

        if (inputEl.files && inputEl.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                box.classList.remove('d-none');
            };
            reader.readAsDataURL(inputEl.files[0]);
        }
    }

    function updateEventStatsUI(stats) {
        if (!stats) return;
        document.getElementById('statTotalEvents').textContent = stats.total;
        document.getElementById('statActiveEvents').textContent = stats.active;
        document.getElementById('statInactiveEvents').textContent = stats.inactive;
    }

    function syncEventsTable(events) {
        if (!Array.isArray(events)) return;
        const tbody = document.getElementById('eventsTableBody');
        if (events.length === 0) {
            tbody.innerHTML = `
                <tr id="emptyEventsRow">
                    <td colspan="8" class="text-center text-muted py-4">Belum ada pengumuman / event. Klik "Buat Event Baru" untuk menambahkan.</td>
                </tr>
            `;
            return;
        }
        tbody.innerHTML = events.map(ev => renderEventRowHTML(ev)).join('');
    }

    // PAGINATION RENDERER
    function changeEventPage(page) {
        eventCurrentPage = page;
        renderEventPagination();
    }

    function renderEventPagination() {
        const tbody = document.getElementById('eventsTableBody');
        const allRows = Array.from(tbody.querySelectorAll('tr[id^="event-row-"]'));
        const infoEl = document.getElementById('eventPaginationInfo');
        const controlsEl = document.getElementById('eventPaginationControls');

        let noFilterRow = document.getElementById('noFilterEventsRow');
        if (noFilterRow) noFilterRow.remove();

        if (allRows.length === 0) {
            infoEl.textContent = 'Menampilkan 0 dari 0 data';
            controlsEl.innerHTML = '';
            return;
        }

        const matchedRows = allRows.filter(row => row.dataset.filtered !== '0');
        const unmatchedRows = allRows.filter(row => row.dataset.filtered === '0');

        unmatchedRows.forEach(row => {
            row.style.display = 'none';
        });

        if (matchedRows.length === 0) {
            tbody.insertAdjacentHTML('beforeend', `
                <tr id="noFilterEventsRow">
                    <td colspan="8" class="text-center text-muted py-4">Tidak ada pengumuman yang cocok dengan pencarian atau filter.</td>
                </tr>
            `);
            infoEl.textContent = 'Menampilkan 0 dari 0 data';
            controlsEl.innerHTML = '';
            return;
        }

        const totalItems = matchedRows.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / eventsPerPage));
        if (eventCurrentPage > totalPages) eventCurrentPage = totalPages;
        if (eventCurrentPage < 1) eventCurrentPage = 1;

        const startIndex = (eventCurrentPage - 1) * eventsPerPage;
        const endIndex = Math.min(startIndex + eventsPerPage, totalItems);

        matchedRows.forEach((row, idx) => {
            const numCell = row.querySelector('.event-row-number');
            if (numCell) numCell.textContent = idx + 1;
            row.style.display = (idx >= startIndex && idx < endIndex) ? '' : 'none';
        });

        infoEl.textContent = `Menampilkan ${startIndex + 1}–${endIndex} dari ${totalItems} data`;

        let buttonsHTML = `
            <button type="button"
                    onclick="changeEventPage(${eventCurrentPage - 1})"
                    ${eventCurrentPage === 1 ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
            const activeClass = i === eventCurrentPage ? 'btn-dark text-white' : 'btn-outline-dark';
            buttonsHTML += `
                <button type="button"
                        onclick="changeEventPage(${i})"
                        class="btn ${activeClass} btn-sm rounded-0 px-3 py-1 font-oswald fw-bold">
                    ${i}
                </button>
            `;
        }

        buttonsHTML += `
            <button type="button"
                    onclick="changeEventPage(${eventCurrentPage + 1})"
                    ${eventCurrentPage === totalPages ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        `;

        controlsEl.innerHTML = buttonsHTML;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderEventRowHTML(ev) {
        const isActive = Boolean(ev.is_active);
        const encodedEvent = JSON.stringify(ev).replace(/"/g, '&quot;');

        const thumbHTML = ev.image_url
            ? `<img src="${escapeHtml(ev.image_url)}" alt="${escapeHtml(ev.title)}" class="zz-event-thumb">`
            : `<span class="zz-event-thumb-empty" title="Belum ada gambar"><i class="fa-solid fa-image small"></i></span>`;

        const ctaCell = ev.button_text
            ? `<span class="fw-bold">${escapeHtml(ev.button_text)}</span> <span class="text-muted">(${escapeHtml(ev.button_link || '#')})</span>`
            : `<span class="text-muted">-</span>`;

        const statusBtn = isActive
            ? `<button type="button" onclick="toggleEventStatus(${ev.id})" class="btn btn-dark btn-sm rounded-0 px-3 py-1 font-oswald text-uppercase fw-semibold" title="Klik untuk mematikan pengumuman"><i class="fa-solid fa-toggle-on me-1"></i> Aktif (ON)</button>`
            : `<button type="button" onclick="toggleEventStatus(${ev.id})" class="btn btn-outline-dark btn-sm rounded-0 px-3 py-1 font-oswald text-uppercase fw-semibold" title="Klik untuk mengaktifkan pengumuman"><i class="fa-solid fa-toggle-off me-1"></i> Mati (OFF)</button>`;

        return `
            <tr id="event-row-${ev.id}"
                data-filtered="1"
                data-badge="${(ev.badge || '').toLowerCase()}"
                data-title="${(ev.title || '').toLowerCase()}"
                data-desc="${(ev.description || '').toLowerCase()}"
                data-status="${isActive ? '1' : '0'}">
                <td class="text-center font-oswald fw-bold event-row-number">1</td>
                <td class="text-center">${thumbHTML}</td>
                <td class="text-center">
                    <span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 1px;">
                        ${escapeHtml(ev.badge)}
                    </span>
                </td>
                <td class="fw-bold text-dark">${escapeHtml(ev.title)}</td>
                <td class="text-secondary zz-event-desc-cell" title="${escapeHtml(ev.description)}">${escapeHtml(ev.description)}</td>
                <td class="font-oswald small text-dark">${ctaCell}</td>
                <td class="text-center">${statusBtn}</td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button type="button" data-event="${encodedEvent}" onclick="openEditEventModal(this)" class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Edit Event">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </button>
                        <button type="button" onclick="openDeleteEventModal(${ev.id}, '${ev.title.replace(/'/g, "\\'")}')" class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Hapus Event">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    // Dropdown Status Helpers
    function selectCreateEventStatus(val, label, el) {
        document.getElementById('createEventStatus').value = val;
        document.getElementById('createEventStatusLabel').textContent = label;
        document.querySelectorAll('.zz-create-event-status').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    function selectEditEventStatus(val, label, el) {
        document.getElementById('editEventStatus').value = val;
        document.getElementById('editEventStatusLabel').textContent = label;
        document.querySelectorAll('.zz-edit-event-status').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    // 1. CREATE EVENT (FormData + Upload Gambar)
    function openCreateEventModal() {
        document.getElementById('createEventForm').reset();
        document.getElementById('createEventBadge').value = 'ANNOUNCEMENT';
        document.getElementById('createEventErrors').classList.add('d-none');

        const previewBox = document.getElementById('createEventPreviewBox');
        if (previewBox) previewBox.classList.add('d-none');

        const defaultOpt = document.querySelector('.zz-create-event-status[data-status-val="1"]');
        selectCreateEventStatus('1', 'Aktif (Tayang)', defaultOpt);

        showZzModal('createEventModal');
    }

    async function submitCreateEvent(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('createEventSubmitBtn');
        const errorBox = document.getElementById('createEventErrors');

        const formData = new FormData();
        formData.append('badge', document.getElementById('createEventBadge').value);
        formData.append('title', document.getElementById('createEventTitle').value);
        formData.append('description', document.getElementById('createEventDescription').value);
        formData.append('button_text', document.getElementById('createEventBtnText').value);
        formData.append('button_link', document.getElementById('createEventBtnLink').value);
        formData.append('is_active', document.getElementById('createEventStatus').value);

        const imageInput = document.getElementById('createEventImage');
        if (imageInput && imageInput.files && imageInput.files[0]) {
            formData.append('image', imageInput.files[0]);
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch('/admin/events', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getEventCsrf()
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal menyimpan event.');
                errorBox.classList.remove('d-none');
                return;
            }

            syncEventsTable(data.events);
            updateEventStatsUI(data.stats);
            applyEventFilters(true);

            hideZzModal('createEventModal');
            showZzToast('Berhasil Create Event', `Pengumuman "${data.event.title}" berhasil dibuat.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan Event';
        }
    }

    // 2. UPDATE EVENT (FormData + Upload Gambar)
    function openEditEventModal(btnEl) {
        const ev = JSON.parse(btnEl.getAttribute('data-event'));
        document.getElementById('updateEventErrors').classList.add('d-none');
        document.getElementById('editEventId').value = ev.id;
        document.getElementById('editEventBadge').value = ev.badge || 'ANNOUNCEMENT';
        document.getElementById('editEventTitle').value = ev.title || '';
        document.getElementById('editEventDescription').value = ev.description || '';
        document.getElementById('editEventBtnText').value = ev.button_text || '';
        document.getElementById('editEventBtnLink').value = ev.button_link || '';

        const imageInput = document.getElementById('editEventImage');
        if (imageInput) imageInput.value = '';

        const previewBox = document.getElementById('editEventPreviewBox');
        const previewImg = document.getElementById('editEventPreviewImg');
        if (previewBox && previewImg) {
            if (ev.image_url) {
                previewImg.src = ev.image_url;
                previewBox.classList.remove('d-none');
            } else {
                previewBox.classList.add('d-none');
            }
        }

        const statusVal = ev.is_active ? '1' : '0';
        const statusLabel = ev.is_active ? 'Aktif (Tayang)' : 'Nonaktif (Mati)';
        const activeOpt = document.querySelector(`.zz-edit-event-status[data-status-val="${statusVal}"]`);
        selectEditEventStatus(statusVal, statusLabel, activeOpt);

        showZzModal('updateEventModal');
    }

    async function submitUpdateEvent(e) {
        e.preventDefault();
        const eventId = document.getElementById('editEventId').value;
        const submitBtn = document.getElementById('updateEventSubmitBtn');
        const errorBox = document.getElementById('updateEventErrors');

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('badge', document.getElementById('editEventBadge').value);
        formData.append('title', document.getElementById('editEventTitle').value);
        formData.append('description', document.getElementById('editEventDescription').value);
        formData.append('button_text', document.getElementById('editEventBtnText').value);
        formData.append('button_link', document.getElementById('editEventBtnLink').value);
        formData.append('is_active', document.getElementById('editEventStatus').value);

        const imageInput = document.getElementById('editEventImage');
        if (imageInput && imageInput.files && imageInput.files[0]) {
            formData.append('image', imageInput.files[0]);
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch(`/admin/events/${eventId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getEventCsrf()
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal memperbarui event.');
                errorBox.classList.remove('d-none');
                return;
            }

            syncEventsTable(data.events);
            updateEventStatsUI(data.stats);
            applyEventFilters(false);

            hideZzModal('updateEventModal');
            showZzToast('Berhasil Update Event', `Pengumuman "${data.event.title}" telah diperbarui.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Simpan Perubahan';
        }
    }

    // 3. TOGGLE HIDUP / MATI LANGSUNG DI TABEL (Eksklusif 1 Aktif)
    async function toggleEventStatus(id) {
        try {
            const response = await fetch(`/admin/events/${id}/toggle`, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getEventCsrf()
                }
            });

            const data = await response.json();
            if (!response.ok) {
                showZzToast('Gagal Mengubah Status', data.message || 'Terjadi kesalahan.', true);
                return;
            }

            syncEventsTable(data.events);
            updateEventStatsUI(data.stats);
            applyEventFilters(false);

            showZzToast(
                data.event.is_active ? 'Announcement Aktif (ON)' : 'Announcement Dimatikan (OFF)',
                data.message
            );
        } catch (err) {
            showZzToast('Error Jaringan', 'Gagal mengubah status tayang.', true);
        }
    }

    // 4. DELETE EVENT
    function openDeleteEventModal(id, title) {
        document.getElementById('deleteEventTargetId').value = id;
        document.getElementById('deleteEventTargetTitle').textContent = title;
        showZzModal('deleteEventModal');
    }

    async function confirmDeleteEvent() {
        const id = document.getElementById('deleteEventTargetId').value;
        const targetTitle = document.getElementById('deleteEventTargetTitle').textContent;
        const btn = document.getElementById('confirmDeleteEventBtn');
        btn.disabled = true;
        btn.textContent = 'Menghapus...';

        try {
            const response = await fetch(`/admin/events/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getEventCsrf()
                }
            });

            const data = await response.json();

            if (!response.ok) {
                hideZzModal('deleteEventModal');
                showZzToast('Gagal Menghapus', data.message || 'Tidak dapat menghapus data ini.', true);
                return;
            }

            syncEventsTable(data.events);
            updateEventStatsUI(data.stats);
            applyEventFilters(false);

            hideZzModal('deleteEventModal');
            showZzToast('Berhasil Delete Event', `Pengumuman "${targetTitle}" telah dihapus.`);
        } catch (err) {
            showZzToast('Error Jaringan', 'Terjadi kesalahan saat menghapus data.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Ya, Hapus';
        }
    }

    // FILTER & SEARCH EVENT
    function selectEventStatusFilter(value, label, el) {
        document.getElementById('eventStatusFilter').value = value;
        document.getElementById('eventStatusFilterLabel').textContent = label;

        document.querySelectorAll('.zz-filter-event-status').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');

        filterEventsTable();
    }

    function filterEventsTable() {
        applyEventFilters(true);
    }

    function applyEventFilters(resetPage = true) {
        const keyword = document.getElementById('eventSearchInput').value.toLowerCase().trim();
        const statusFilter = document.getElementById('eventStatusFilter').value;
        const rows = document.querySelectorAll('#eventsTableBody tr[id^="event-row-"]');

        rows.forEach(row => {
            const badge = row.dataset.badge || '';
            const title = row.dataset.title || '';
            const desc = row.dataset.desc || '';
            const status = row.dataset.status || '';

            const matchKeyword = badge.includes(keyword) || title.includes(keyword) || desc.includes(keyword);
            const matchStatus = statusFilter === 'all' || status === statusFilter;

            row.dataset.filtered = (matchKeyword && matchStatus) ? '1' : '0';
        });

        if (resetPage) eventCurrentPage = 1;
        renderEventPagination();
    }
</script>
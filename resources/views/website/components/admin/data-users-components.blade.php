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

    /* Wrapper Tabel Horizontal Tanpa Scrollbar Terlihat */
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

    /* Paksa Semua Sel Memanjang Satu Baris & Tinggi Seragam */
    #usersDataTable {
        min-width: 1260px;
        width: 100%;
        border-collapse: collapse;
    }

    #usersDataTable th,
    #usersDataTable td {
        white-space: nowrap;
        vertical-align: middle;
        padding: 13px 16px;
    }

    #zzToastContainer {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1090;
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
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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

{{-- Container Toast Notification --}}
<div id="zzToastContainer" aria-live="polite"></div>

<div class="container-fluid px-0">
    {{-- Header Halaman Data Users --}}
    <div class="p-4 border border-dark bg-white mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="category-badge mb-2 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 11px;">
                    Account & Role Management
                </span>
                <h1 class="fw-bold text-uppercase font-black-ops my-1 text-dark" style="font-size: 2.5rem; line-height: 1.05; letter-spacing: -1px;">
                    DATA USERS
                </h1>
                <p class="text-secondary font-montserrat small mb-0">
                    Kelola seluruh akun terdaftar mulai dari role <strong>Admin</strong> hingga <strong>User (Pembeli)</strong>, buat akun baru langsung dari panel ini, ubah hak akses, atau hapus akun secara real-time.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.users.export-pdf') }}" class="btn btn-outline-dark rounded-0 px-3 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
                </a>
                <button type="button" onclick="openCreateUserModal()" class="btn btn-dark rounded-0 px-4 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-user-plus me-2"></i> Tambah User Baru
                </button>
            </div>
        </div>
    </div>

    {{-- 3 Kartu Total Role Users --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Total Semua Akun</span>
                    <span id="statTotalUsers" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $users->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Seluruh pengguna sistem</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-users fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Role Administrator</span>
                    <span id="statTotalAdmins" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $users->where('role', 'admin')->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Hak akses penuh panel</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-user-shield fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Role User / Pembeli</span>
                    <span id="statTotalMembers" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $users->where('role', 'user')->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Akun pengunjung & pembeli</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-user-tag fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter, Pencarian & Tabel Data Users --}}
    <div class="p-4 border border-dark bg-white">
        <div class="row g-3 align-items-center border-bottom border-dark pb-3 mb-3">
            <div class="col-md-5">
                <h2 class="h6 font-press-start text-uppercase fw-bold m-0" style="font-size: 0.9rem;">
                    DAFTAR AKUN TERDAFTAR
                </h2>
                <span class="font-oswald text-uppercase text-muted small">Geser tabel ke samping untuk lihat kolom lengkap</span>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-dark text-white border-dark rounded-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text"
                           id="userSearchInput"
                           onkeyup="filterUsersTable()"
                           class="form-control rounded-0 border-dark font-montserrat small"
                           placeholder="Cari nama, email, atau no. hp...">
                </div>
            </div>

            {{-- Custom Dropdown Filter Role (Hover Hitam) --}}
            <div class="col-md-3">
                <input type="hidden" id="userRoleFilter" value="all">
                <div class="dropdown w-100">
                    <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                            type="button"
                            id="roleFilterDropdownBtn"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span id="roleFilterLabel">Semua Role</span>
                    </button>
                    <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="roleFilterDropdownBtn">
                        <li>
                            <button type="button" onclick="selectRoleFilter('all', 'Semua Role', this)" class="dropdown-item zz-role-option zz-filter-role-option active rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Semua Role
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="selectRoleFilter('admin', 'Role: Admin', this)" class="dropdown-item zz-role-option zz-filter-role-option rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Role: Admin
                            </button>
                        </li>
                        <li>
                            <button type="button" onclick="selectRoleFilter('user', 'Role: User', this)" class="dropdown-item zz-role-option zz-filter-role-option rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Role: User
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Tabel Memanjang Horizontal Tanpa Scrollbar Terlihat --}}
        <div class="zz-table-scroll" id="usersTableScrollWrapper">
            <table class="table table-bordered border-dark align-middle mb-0" id="usersDataTable">
                <thead class="table-dark font-oswald text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th style="min-width: 210px;">Nama</th>
                        <th style="min-width: 240px;">Email</th>
                        <th class="text-center" style="width: 130px;">Role</th>
                        <th style="min-width: 155px;">No. Telepon</th>
                        <th style="min-width: 310px;">Alamat</th>
                        <th class="text-center" style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody" class="font-montserrat" style="font-size: 13px;">
                    @forelse($users as $index => $u)
                        <tr id="user-row-{{ $u->id }}"
                            data-filtered="1"
                            data-name="{{ strtolower($u->name) }}"
                            data-email="{{ strtolower($u->email) }}"
                            data-phone="{{ strtolower($u->phone ?? '') }}"
                            data-role="{{ $u->role }}">
                            <td class="text-center font-oswald fw-bold row-number">{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-bold text-dark">{{ $u->name }}</span>
                                @if($u->id === Auth::id())
                                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase ms-1" style="font-size: 9px;">Anda</span>
                                @endif
                            </td>
                            <td class="text-secondary">{{ $u->email }}</td>
                            <td class="text-center">
                                @if($u->role === 'admin')
                                    <span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;">
                                        <i class="fa-solid fa-shield-halved me-1"></i> Admin
                                    </span>
                                @else
                                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;">
                                        <i class="fa-solid fa-user me-1"></i> User
                                    </span>
                                @endif
                            </td>
                            <td class="font-oswald text-dark">{{ $u->phone ?: '-' }}</td>
                            <td class="text-secondary">{{ $u->address ?: '-' }}</td>
                            <td class="text-center">
                                @if($u->id === Auth::id())
                                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 10px; letter-spacing: 0.5px;">
                                        <i class="fa-solid fa-lock me-1"></i> Sesi Aktif
                                    </span>
                                @else
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                data-user="{{ json_encode($u) }}"
                                                onclick="openEditUserModal(this)"
                                                class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                                title="Edit User">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>

                                        <button type="button"
                                                onclick="openDeleteUserModal({{ $u->id }}, '{{ addslashes($u->name) }}')"
                                                class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                                title="Hapus User">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyUsersRow">
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data user di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Bar Hitam-Putih --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top border-dark">
            <span id="userPaginationInfo" class="font-oswald text-uppercase small text-muted fw-semibold">
                Menampilkan 0 data
            </span>
            <div id="userPaginationControls" class="d-inline-flex flex-wrap gap-1"></div>
        </div>
    </div>
</div>

{{-- Include 3 Modal Terpisah ke Root Body --}}
@push('modals')
    @include('website.components.admin.modal.CREATE-DU')
    @include('website.components.admin.modal.UPDATE-DU')
    @include('website.components.admin.modal.DELETE-DU')
@endpush

<script>
    const currentAuthId = {{ Auth::id() }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let userCurrentPage = 1;
    const usersPerPage = 5;

    // Drag, Shift+Scroll Horizontal & Inisialisasi Pagination Tabel Users
    document.addEventListener('DOMContentLoaded', function () {
        renderUserPagination();

        const scrollWrap = document.getElementById('usersTableScrollWrapper');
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

    // Toast Notification Hitam-Putih
    function showZzToast(title, subtitle, isError = false) {
        const container = document.getElementById('zzToastContainer');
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

    function updateUserStatsUI(stats) {
        if (!stats) return;
        document.getElementById('statTotalUsers').textContent = stats.total;
        document.getElementById('statTotalAdmins').textContent = stats.admins;
        document.getElementById('statTotalMembers').textContent = stats.users;
    }

    // PAGINATION RENDERER
    function changeUserPage(page) {
        userCurrentPage = page;
        renderUserPagination();
    }

    function renderUserPagination() {
        const tbody = document.getElementById('usersTableBody');
        const allRows = Array.from(tbody.querySelectorAll('tr[id^="user-row-"]'));
        const infoEl = document.getElementById('userPaginationInfo');
        const controlsEl = document.getElementById('userPaginationControls');

        let noFilterRow = document.getElementById('noFilterUsersRow');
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
                <tr id="noFilterUsersRow">
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada akun yang cocok dengan pencarian atau filter.</td>
                </tr>
            `);
            infoEl.textContent = 'Menampilkan 0 dari 0 data';
            controlsEl.innerHTML = '';
            return;
        }

        const totalItems = matchedRows.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / usersPerPage));
        if (userCurrentPage > totalPages) userCurrentPage = totalPages;
        if (userCurrentPage < 1) userCurrentPage = 1;

        const startIndex = (userCurrentPage - 1) * usersPerPage;
        const endIndex = Math.min(startIndex + usersPerPage, totalItems);

        matchedRows.forEach((row, idx) => {
            const numCell = row.querySelector('.row-number');
            if (numCell) numCell.textContent = idx + 1;
            row.style.display = (idx >= startIndex && idx < endIndex) ? '' : 'none';
        });

        infoEl.textContent = `Menampilkan ${startIndex + 1}–${endIndex} dari ${totalItems} data`;

        let buttonsHTML = `
            <button type="button"
                    onclick="changeUserPage(${userCurrentPage - 1})"
                    ${userCurrentPage === 1 ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
            const activeClass = i === userCurrentPage ? 'btn-dark text-white' : 'btn-outline-dark';
            buttonsHTML += `
                <button type="button"
                        onclick="changeUserPage(${i})"
                        class="btn ${activeClass} btn-sm rounded-0 px-3 py-1 font-oswald fw-bold">
                    ${i}
                </button>
            `;
        }

        buttonsHTML += `
            <button type="button"
                    onclick="changeUserPage(${userCurrentPage + 1})"
                    ${userCurrentPage === totalPages ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        `;

        controlsEl.innerHTML = buttonsHTML;
    }

    function renderUserRowHTML(u) {
        const isSelf = u.id === currentAuthId;
        const roleBadge = u.role === 'admin'
            ? `<span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;"><i class="fa-solid fa-shield-halved me-1"></i> Admin</span>`
            : `<span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;"><i class="fa-solid fa-user me-1"></i> User</span>`;

        const selfBadge = isSelf
            ? `<span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase ms-1" style="font-size: 9px;">Anda</span>`
            : '';

        const encodedUser = JSON.stringify(u).replace(/"/g, '&quot;');

        const actionCell = isSelf
            ? `<span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 10px; letter-spacing: 0.5px;"><i class="fa-solid fa-lock me-1"></i> Sesi Aktif</span>`
            : `<div class="d-inline-flex gap-1">
                   <button type="button" data-user="${encodedUser}" onclick="openEditUserModal(this)" class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Edit User">
                       <i class="fa-solid fa-pen-to-square"></i> Edit
                   </button>
                   <button type="button" onclick="openDeleteUserModal(${u.id}, '${u.name.replace(/'/g, "\\'")}')" class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Hapus User">
                       <i class="fa-solid fa-trash"></i>
                   </button>
               </div>`;

        return `
            <tr id="user-row-${u.id}"
                data-filtered="1"
                data-name="${(u.name || '').toLowerCase()}"
                data-email="${(u.email || '').toLowerCase()}"
                data-phone="${(u.phone || '').toLowerCase()}"
                data-role="${u.role}">
                <td class="text-center font-oswald fw-bold row-number">1</td>
                <td>
                    <span class="fw-bold text-dark">${u.name}</span> ${selfBadge}
                </td>
                <td class="text-secondary">${u.email}</td>
                <td class="text-center">${roleBadge}</td>
                <td class="font-oswald text-dark">${u.phone ? u.phone : '-'}</td>
                <td class="text-secondary">${u.address ? u.address : '-'}</td>
                <td class="text-center">${actionCell}</td>
            </tr>
        `;
    }

    // Custom Dropdown Helpers untuk Modal Create & Update
    function selectCreateRole(value, label, el) {
        document.getElementById('createUserRole').value = value;
        document.getElementById('createRoleLabel').textContent = label;
        document.querySelectorAll('.zz-create-role-option').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    function selectEditRole(value, label, el) {
        document.getElementById('editUserRole').value = value;
        document.getElementById('editRoleLabel').textContent = label;
        document.querySelectorAll('.zz-edit-role-option').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    // 1. CREATE HANDLER
    function openCreateUserModal() {
        document.getElementById('createUserForm').reset();
        document.getElementById('createFormErrors').classList.add('d-none');

        const defaultOpt = document.querySelector('.zz-create-role-option[data-role-val="user"]');
        selectCreateRole('user', 'User (Pembeli)', defaultOpt);

        showZzModal('createUserModal');
    }

    async function submitCreateUser(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('createUserSubmitBtn');
        const errorBox = document.getElementById('createFormErrors');

        const payload = {
            name: document.getElementById('createUserName').value,
            email: document.getElementById('createUserEmail').value,
            role: document.getElementById('createUserRole').value,
            password: document.getElementById('createUserPassword').value,
            phone: document.getElementById('createUserPhone').value,
            address: document.getElementById('createUserAddress').value,
        };

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch('/admin/users', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal menyimpan data.');
                errorBox.classList.remove('d-none');
                return;
            }

            const emptyRow = document.getElementById('emptyUsersRow');
            if (emptyRow) emptyRow.remove();

            document.getElementById('usersTableBody').insertAdjacentHTML('afterbegin', renderUserRowHTML(data.user));
            updateUserStatsUI(data.stats);
            applyUserFilters(true);

            hideZzModal('createUserModal');
            showZzToast('Berhasil Create Data', `Akun ${data.user.name} (${data.user.role}) berhasil ditambahkan.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan User';
        }
    }

    // 2. UPDATE HANDLER
    function openEditUserModal(btnEl) {
        const user = JSON.parse(btnEl.getAttribute('data-user'));
        document.getElementById('updateFormErrors').classList.add('d-none');
        document.getElementById('editUserId').value = user.id;
        document.getElementById('editUserName').value = user.name || '';
        document.getElementById('editUserEmail').value = user.email || '';
        document.getElementById('editUserPhone').value = user.phone || '';
        document.getElementById('editUserAddress').value = user.address || '';
        document.getElementById('editUserPassword').value = '';

        const roleVal = user.role || 'user';
        const roleLabel = roleVal === 'admin' ? 'Admin (Pengelola)' : 'User (Pembeli)';
        const activeOpt = document.querySelector(`.zz-edit-role-option[data-role-val="${roleVal}"]`);
        selectEditRole(roleVal, roleLabel, activeOpt);

        showZzModal('updateUserModal');
    }

    async function submitUpdateUser(e) {
        e.preventDefault();
        const userId = document.getElementById('editUserId').value;
        const submitBtn = document.getElementById('updateUserSubmitBtn');
        const errorBox = document.getElementById('updateFormErrors');

        const payload = {
            name: document.getElementById('editUserName').value,
            email: document.getElementById('editUserEmail').value,
            role: document.getElementById('editUserRole').value,
            password: document.getElementById('editUserPassword').value,
            phone: document.getElementById('editUserPhone').value,
            address: document.getElementById('editUserAddress').value,
        };

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch(`/admin/users/${userId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal memperbarui data.');
                errorBox.classList.remove('d-none');
                return;
            }

            const existingRow = document.getElementById(`user-row-${data.user.id}`);
            if (existingRow) {
                existingRow.outerHTML = renderUserRowHTML(data.user);
            }

            updateUserStatsUI(data.stats);
            applyUserFilters(false);

            hideZzModal('updateUserModal');
            showZzToast('Berhasil Update Data', `Perubahan pada akun ${data.user.name} telah disimpan.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Simpan Perubahan';
        }
    }

    // 3. DELETE HANDLER
    function openDeleteUserModal(id, name) {
        document.getElementById('deleteUserTargetId').value = id;
        document.getElementById('deleteUserTargetName').textContent = name;
        showZzModal('deleteUserModal');
    }

    async function confirmDeleteUser() {
        const id = document.getElementById('deleteUserTargetId').value;
        const targetName = document.getElementById('deleteUserTargetName').textContent;
        const btn = document.getElementById('confirmDeleteUserBtn');
        btn.disabled = true;
        btn.textContent = 'Menghapus...';

        try {
            const response = await fetch(`/admin/users/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await response.json();

            if (!response.ok) {
                hideZzModal('deleteUserModal');
                showZzToast('Gagal Menghapus', data.message || 'Tidak dapat menghapus akun ini.', true);
                return;
            }

            const row = document.getElementById(`user-row-${id}`);
            if (row) row.remove();

            const remaining = document.querySelectorAll('#usersTableBody tr[id^="user-row-"]');
            if (remaining.length === 0) {
                document.getElementById('usersTableBody').innerHTML = `
                    <tr id="emptyUsersRow">
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data user di database.</td>
                    </tr>
                `;
            }

            updateUserStatsUI(data.stats);
            renderUserPagination();

            hideZzModal('deleteUserModal');
            showZzToast('Berhasil Delete Data', `Akun ${targetName} telah dihapus dari sistem.`);
        } catch (err) {
            showZzToast('Error Jaringan', 'Terjadi kesalahan saat menghapus data.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Ya, Hapus';
        }
    }

    // FILTER & SEARCH
    function selectRoleFilter(value, label, el) {
        document.getElementById('userRoleFilter').value = value;
        document.getElementById('roleFilterLabel').textContent = label;

        document.querySelectorAll('.zz-filter-role-option').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');

        filterUsersTable();
    }

    function filterUsersTable() {
        applyUserFilters(true);
    }

    function applyUserFilters(resetPage = true) {
        const keyword = document.getElementById('userSearchInput').value.toLowerCase().trim();
        const roleFilter = document.getElementById('userRoleFilter').value;
        const rows = document.querySelectorAll('#usersTableBody tr[id^="user-row-"]');

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const email = row.dataset.email || '';
            const phone = row.dataset.phone || '';
            const role = row.dataset.role || '';

            const matchKeyword = name.includes(keyword) || email.includes(keyword) || phone.includes(keyword);
            const matchRole = roleFilter === 'all' || role === roleFilter;

            row.dataset.filtered = (matchKeyword && matchRole) ? '1' : '0';
        });

        if (resetPage) userCurrentPage = 1;
        renderUserPagination();
    }
</script>
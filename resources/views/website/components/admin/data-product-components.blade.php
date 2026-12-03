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

    #productsDataTable {
        min-width: 1380px;
        width: 100%;
        border-collapse: collapse;
    }

    #productsDataTable th,
    #productsDataTable td {
        white-space: nowrap;
        vertical-align: middle;
        padding: 12px 16px;
    }

    .zz-product-desc-cell {
        max-width: 310px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .zz-product-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border: 1px solid #111111;
        display: inline-block;
    }

    .zz-product-thumb-empty {
        width: 44px;
        height: 44px;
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
    {{-- Header Halaman Data Product --}}
    <div class="p-4 border border-dark bg-white mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="category-badge mb-2 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 11px;">
                    Catalog & Inventory Control
                </span>
                <h1 class="fw-bold text-uppercase font-black-ops my-1 text-dark" style="font-size: 2.5rem; line-height: 1.05; letter-spacing: -1px;">
                    DATA PRODUCT
                </h1>
                <p class="text-secondary font-montserrat small mb-0">
                    Kelola seluruh katalog mainan & diecast ZZ Toys. Setiap penambahan, perubahan harga/stok, maupun penghapusan produk langsung tersinkronisasi dengan katalog halaman user.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.products.export-pdf') }}" class="btn btn-outline-dark rounded-0 px-3 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
                </a>
                <button type="button" onclick="openCreateProductModal()" class="btn btn-dark rounded-0 px-4 py-2 font-oswald text-uppercase fw-semibold" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Product Baru
                </button>
            </div>
        </div>
    </div>

    {{-- 3 Kartu Statistik Product --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Total Jenis Product</span>
                    <span id="statTotalProducts" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $products->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Item terdaftar di katalog</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-boxes-stacked fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Total Stok Tersedia</span>
                    <span id="statTotalStockQty" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ number_format($products->sum('stock'), 0, ',', '.') }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Akumulasi unit seluruh produk</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-cubes fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex justify-content-between align-items-center">
                <div>
                    <span class="d-block font-oswald text-uppercase text-muted small fw-bold mb-1">Stok Menipis / Habis</span>
                    <span id="statLowStockProducts" class="d-block font-black-ops text-dark" style="font-size: 2.3rem; line-height: 1;">
                        {{ $products->where('stock', '<=', 5)->count() }}
                    </span>
                    <span class="font-montserrat text-secondary" style="font-size: 11px;">Produk dengan stok &le; 5 unit</span>
                </div>
                <div class="bg-dark text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter, Pencarian & Tabel Data Product --}}
    <div class="p-4 border border-dark bg-white">
        <div class="row g-3 align-items-center border-bottom border-dark pb-3 mb-3">
            <div class="col-md-5">
                <h2 class="h6 font-press-start text-uppercase fw-bold m-0" style="font-size: 0.9rem;">
                    DAFTAR KATALOG PRODUCT
                </h2>
                <span class="font-oswald text-uppercase text-muted small">Geser tabel ke samping untuk lihat detail lengkap</span>
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-dark text-white border-dark rounded-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text"
                           id="productSearchInput"
                           onkeyup="filterProductsTable()"
                           class="form-control rounded-0 border-dark font-montserrat small"
                           placeholder="Cari nama produk, slug, atau deskripsi...">
                </div>
            </div>

            {{-- Custom Dropdown Filter Kategori (Hover Hitam) --}}
            <div class="col-md-3">
                <input type="hidden" id="productCategoryFilter" value="all">
                <div class="dropdown w-100">
                    <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                            type="button"
                            id="productCategoryFilterBtn"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span id="productCategoryFilterLabel">Semua Kategori</span>
                    </button>
                    <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="productCategoryFilterBtn">
                        <li>
                            <button type="button" onclick="selectProductCategoryFilter('all', 'Semua Kategori', this)" class="dropdown-item zz-role-option zz-filter-prod-cat active rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                Semua Kategori
                            </button>
                        </li>
                        @foreach($productCategories as $cat)
                            <li>
                                <button type="button" onclick="selectProductCategoryFilter('{{ $cat }}', '{{ strtoupper(str_replace('_', ' ', $cat)) }}', this)" class="dropdown-item zz-role-option zz-filter-prod-cat rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                    {{ strtoupper(str_replace('_', ' ', $cat)) }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Tabel Memanjang Horizontal Tanpa Scrollbar Terlihat --}}
        <div class="zz-table-scroll" id="productsTableScrollWrapper">
            <table class="table table-bordered border-dark align-middle mb-0" id="productsDataTable">
                <thead class="table-dark font-oswald text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th class="text-center" style="width: 85px;">Foto</th>
                        <th style="min-width: 240px;">Nama Product</th>
                        <th class="text-center" style="width: 165px;">Kategori</th>
                        <th style="min-width: 145px;">Harga</th>
                        <th class="text-center" style="width: 120px;">Stok</th>
                        <th style="min-width: 310px;">Deskripsi</th>
                        <th class="text-center" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody" class="font-montserrat" style="font-size: 13px;">
                    @forelse($products as $index => $p)
                        @php
                            $resolvedImg = null;
                            if ($p->image) {
                                if (\Illuminate\Support\Str::startsWith($p->image, ['http://', 'https://'])) {
                                    $resolvedImg = $p->image;
                                } elseif (file_exists(public_path(ltrim($p->image, '/')))) {
                                    $resolvedImg = asset(ltrim($p->image, '/'));
                                } else {
                                    $resolvedImg = asset('storage/' . ltrim($p->image, '/'));
                                }
                            }
                            $pPayload = $p->toArray();
                            $pPayload['image_url'] = $resolvedImg;
                        @endphp
                        <tr id="product-row-{{ $p->id }}"
                            data-filtered="1"
                            data-name="{{ strtolower($p->name) }}"
                            data-slug="{{ strtolower($p->slug) }}"
                            data-desc="{{ strtolower($p->description) }}"
                            data-category="{{ $p->category }}">
                            <td class="text-center font-oswald fw-bold product-row-number">{{ $index + 1 }}</td>
                            <td class="text-center">
                                @if($resolvedImg)
                                    <img src="{{ $resolvedImg }}" alt="{{ $p->name }}" class="zz-product-thumb">
                                @else
                                    <span class="zz-product-thumb-empty" title="Belum ada foto">
                                        <i class="fa-solid fa-image small"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $p->name }}</span>
                                <span class="text-muted ms-1" style="font-size: 11px;">({{ $p->slug }})</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;">
                                    {{ strtoupper(str_replace('_', ' ', $p->category)) }}
                                </span>
                            </td>
                            <td class="font-oswald fw-bold text-dark">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($p->stock <= 0)
                                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-2 py-1" style="font-size: 11px;">
                                        Habis (0)
                                    </span>
                                @else
                                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-2 py-1" style="font-size: 11px;">
                                        {{ $p->stock }} Unit
                                    </span>
                                @endif
                            </td>
                            <td class="text-secondary zz-product-desc-cell" title="{{ $p->description }}">{{ $p->description }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            data-product="{{ json_encode($pPayload) }}"
                                            onclick="openEditProductModal(this)"
                                            class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                            title="Edit Product">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>

                                    <button type="button"
                                            onclick="openDeleteProductModal({{ $p->id }}, '{{ addslashes($p->name) }}')"
                                            class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase"
                                            title="Hapus Product">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyProductsRow">
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data produk di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Bar Hitam-Putih --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top border-dark">
            <span id="productPaginationInfo" class="font-oswald text-uppercase small text-muted fw-semibold">
                Menampilkan 0 data
            </span>
            <div id="productPaginationControls" class="d-inline-flex flex-wrap gap-1"></div>
        </div>
    </div>
</div>

{{-- Include 3 Modal Terpisah ke Root Body --}}
@push('modals')
    @include('website.components.admin.modal.CREATE-DP')
    @include('website.components.admin.modal.UPDATE-DP')
    @include('website.components.admin.modal.DELETE-DP')
@endpush

<script>
    const defaultProductCategory = @json($productCategories[0] ?? 'best_seller');
    let productCurrentPage = 1;
    const productsPerPage = 5;

    document.addEventListener('DOMContentLoaded', function () {
        renderProductPagination();

        const scrollWrap = document.getElementById('productsTableScrollWrapper');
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

    function getProductCsrf() {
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

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function formatCategoryLabel(cat) {
        return String(cat || '').replace(/_/g, ' ').toUpperCase();
    }

    function escapeProductHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function updateProductStatsUI(stats) {
        if (!stats) return;
        document.getElementById('statTotalProducts').textContent = stats.total;
        document.getElementById('statTotalStockQty').textContent = Number(stats.total_qty || 0).toLocaleString('id-ID');
        document.getElementById('statLowStockProducts').textContent = stats.low_stock;
    }

    // PAGINATION RENDERER
    function changeProductPage(page) {
        productCurrentPage = page;
        renderProductPagination();
    }

    function renderProductPagination() {
        const tbody = document.getElementById('productsTableBody');
        const allRows = Array.from(tbody.querySelectorAll('tr[id^="product-row-"]'));
        const infoEl = document.getElementById('productPaginationInfo');
        const controlsEl = document.getElementById('productPaginationControls');

        let noFilterRow = document.getElementById('noFilterProductsRow');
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
                <tr id="noFilterProductsRow">
                    <td colspan="8" class="text-center text-muted py-4">Tidak ada produk yang cocok dengan pencarian atau filter.</td>
                </tr>
            `);
            infoEl.textContent = 'Menampilkan 0 dari 0 data';
            controlsEl.innerHTML = '';
            return;
        }

        const totalItems = matchedRows.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / productsPerPage));
        if (productCurrentPage > totalPages) productCurrentPage = totalPages;
        if (productCurrentPage < 1) productCurrentPage = 1;

        const startIndex = (productCurrentPage - 1) * productsPerPage;
        const endIndex = Math.min(startIndex + productsPerPage, totalItems);

        matchedRows.forEach((row, idx) => {
            const numCell = row.querySelector('.product-row-number');
            if (numCell) numCell.textContent = idx + 1;
            row.style.display = (idx >= startIndex && idx < endIndex) ? '' : 'none';
        });

        infoEl.textContent = `Menampilkan ${startIndex + 1}–${endIndex} dari ${totalItems} data`;

        let buttonsHTML = `
            <button type="button"
                    onclick="changeProductPage(${productCurrentPage - 1})"
                    ${productCurrentPage === 1 ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
            const activeClass = i === productCurrentPage ? 'btn-dark text-white' : 'btn-outline-dark';
            buttonsHTML += `
                <button type="button"
                        onclick="changeProductPage(${i})"
                        class="btn ${activeClass} btn-sm rounded-0 px-3 py-1 font-oswald fw-bold">
                    ${i}
                </button>
            `;
        }

        buttonsHTML += `
            <button type="button"
                    onclick="changeProductPage(${productCurrentPage + 1})"
                    ${productCurrentPage === totalPages ? 'disabled' : ''}
                    class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        `;

        controlsEl.innerHTML = buttonsHTML;
    }

    function previewProductImage(inputEl, boxId, imgId) {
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

    function renderProductRowHTML(p) {
        const encodedProduct = JSON.stringify(p).replace(/"/g, '&quot;');
        const thumbHTML = p.image_url
            ? `<img src="${escapeProductHtml(p.image_url)}" alt="${escapeProductHtml(p.name)}" class="zz-product-thumb">`
            : `<span class="zz-product-thumb-empty" title="Belum ada foto"><i class="fa-solid fa-image small"></i></span>`;

        const stockLabel = Number(p.stock) <= 0 ? 'Habis (0)' : `${p.stock} Unit`;

        return `
            <tr id="product-row-${p.id}"
                data-filtered="1"
                data-name="${(p.name || '').toLowerCase()}"
                data-slug="${(p.slug || '').toLowerCase()}"
                data-desc="${(p.description || '').toLowerCase()}"
                data-category="${p.category}">
                <td class="text-center font-oswald fw-bold product-row-number">1</td>
                <td class="text-center">${thumbHTML}</td>
                <td>
                    <span class="fw-bold text-dark">${escapeProductHtml(p.name)}</span>
                    <span class="text-muted ms-1" style="font-size: 11px;">(${escapeProductHtml(p.slug)})</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-dark text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 0.5px;">
                        ${escapeProductHtml(formatCategoryLabel(p.category))}
                    </span>
                </td>
                <td class="font-oswald fw-bold text-dark">${formatRupiah(p.price)}</td>
                <td class="text-center">
                    <span class="badge bg-white text-dark border border-dark rounded-0 font-oswald text-uppercase px-2 py-1" style="font-size: 11px;">
                        ${stockLabel}
                    </span>
                </td>
                <td class="text-secondary zz-product-desc-cell" title="${escapeProductHtml(p.description)}">${escapeProductHtml(p.description)}</td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button type="button" data-product="${encodedProduct}" onclick="openEditProductModal(this)" class="btn btn-outline-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Edit Product">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </button>
                        <button type="button" onclick="openDeleteProductModal(${p.id}, '${p.name.replace(/'/g, "\\'")}')" class="btn btn-dark btn-sm rounded-0 px-2 py-1 font-oswald text-uppercase" title="Hapus Product">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    // Dropdown Kategori Helpers
    function selectCreateProductCategory(val, label, el) {
        document.getElementById('createProductCategory').value = val;
        document.getElementById('createProductCategoryLabel').textContent = label;
        document.querySelectorAll('.zz-create-prod-cat').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    function selectEditProductCategory(val, label, el) {
        document.getElementById('editProductCategory').value = val;
        document.getElementById('editProductCategoryLabel').textContent = label;
        document.querySelectorAll('.zz-edit-prod-cat').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    // 1. CREATE PRODUCT
    function openCreateProductModal() {
        document.getElementById('createProductForm').reset();
        document.getElementById('createProductErrors').classList.add('d-none');

        const previewBox = document.getElementById('createProductPreviewBox');
        if (previewBox) previewBox.classList.add('d-none');

        const defaultOpt = document.querySelector(`.zz-create-prod-cat[data-cat-val="${defaultProductCategory}"]`);
        selectCreateProductCategory(defaultProductCategory, formatCategoryLabel(defaultProductCategory), defaultOpt);

        showZzModal('createProductModal');
    }

    async function submitCreateProduct(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('createProductSubmitBtn');
        const errorBox = document.getElementById('createProductErrors');

        const formData = new FormData();
        formData.append('name', document.getElementById('createProductName').value);
        formData.append('category', document.getElementById('createProductCategory').value);
        formData.append('price', document.getElementById('createProductPrice').value);
        formData.append('stock', document.getElementById('createProductStock').value);
        formData.append('description', document.getElementById('createProductDescription').value);

        const imageInput = document.getElementById('createProductImage');
        if (imageInput && imageInput.files && imageInput.files[0]) {
            formData.append('image', imageInput.files[0]);
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch('/admin/products', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getProductCsrf()
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal menyimpan product.');
                errorBox.classList.remove('d-none');
                return;
            }

            const emptyRow = document.getElementById('emptyProductsRow');
            if (emptyRow) emptyRow.remove();

            document.getElementById('productsTableBody').insertAdjacentHTML('afterbegin', renderProductRowHTML(data.product));
            updateProductStatsUI(data.stats);
            filterProductsTable();

            hideZzModal('createProductModal');
            showZzToast('Berhasil Create Product', `Produk "${data.product.name}" berhasil ditambahkan.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan Product';
        }
    }

    // 2. UPDATE PRODUCT
    function openEditProductModal(btnEl) {
        const p = JSON.parse(btnEl.getAttribute('data-product'));
        document.getElementById('updateProductErrors').classList.add('d-none');
        document.getElementById('editProductId').value = p.id;
        document.getElementById('editProductName').value = p.name || '';
        document.getElementById('editProductPrice').value = p.price ?? 0;
        document.getElementById('editProductStock').value = p.stock ?? 0;
        document.getElementById('editProductDescription').value = p.description || '';

        const imageInput = document.getElementById('editProductImage');
        if (imageInput) imageInput.value = '';

        const previewBox = document.getElementById('editProductPreviewBox');
        const previewImg = document.getElementById('editProductPreviewImg');
        if (previewBox && previewImg) {
            if (p.image_url) {
                previewImg.src = p.image_url;
                previewBox.classList.remove('d-none');
            } else {
                previewBox.classList.add('d-none');
            }
        }

        const catVal = p.category || defaultProductCategory;
        const activeOpt = document.querySelector(`.zz-edit-prod-cat[data-cat-val="${catVal}"]`);
        selectEditProductCategory(catVal, formatCategoryLabel(catVal), activeOpt);

        showZzModal('updateProductModal');
    }

    async function submitUpdateProduct(e) {
        e.preventDefault();
        const productId = document.getElementById('editProductId').value;
        const submitBtn = document.getElementById('updateProductSubmitBtn');
        const errorBox = document.getElementById('updateProductErrors');

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('name', document.getElementById('editProductName').value);
        formData.append('category', document.getElementById('editProductCategory').value);
        formData.append('price', document.getElementById('editProductPrice').value);
        formData.append('stock', document.getElementById('editProductStock').value);
        formData.append('description', document.getElementById('editProductDescription').value);

        const imageInput = document.getElementById('editProductImage');
        if (imageInput && imageInput.files && imageInput.files[0]) {
            formData.append('image', imageInput.files[0]);
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        errorBox.classList.add('d-none');

        try {
            const response = await fetch(`/admin/products/${productId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getProductCsrf()
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                errorBox.innerHTML = data.errors
                    ? '<ul class="mb-0 ps-3">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>'
                    : (data.message || 'Gagal memperbarui product.');
                errorBox.classList.remove('d-none');
                return;
            }

            const existingRow = document.getElementById(`product-row-${data.product.id}`);
            if (existingRow) {
                existingRow.outerHTML = renderProductRowHTML(data.product);
            }

            updateProductStatsUI(data.stats);
            applyProductFilters(false);

            hideZzModal('updateProductModal');
            showZzToast('Berhasil Update Product', `Perubahan pada "${data.product.name}" telah disimpan.`);
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Simpan Perubahan';
        }
    }

    // 3. DELETE PRODUCT
    function openDeleteProductModal(id, name) {
        document.getElementById('deleteProductTargetId').value = id;
        document.getElementById('deleteProductTargetName').textContent = name;
        showZzModal('deleteProductModal');
    }

    async function confirmDeleteProduct() {
        const id = document.getElementById('deleteProductTargetId').value;
        const targetName = document.getElementById('deleteProductTargetName').textContent;
        const btn = document.getElementById('confirmDeleteProductBtn');
        btn.disabled = true;
        btn.textContent = 'Menghapus...';

        try {
            const response = await fetch(`/admin/products/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getProductCsrf()
                }
            });

            const data = await response.json();

            if (!response.ok) {
                hideZzModal('deleteProductModal');
                showZzToast('Gagal Menghapus', data.message || 'Tidak dapat menghapus data ini.', true);
                return;
            }

            const row = document.getElementById(`product-row-${id}`);
            if (row) row.remove();

            const remaining = document.querySelectorAll('#productsTableBody tr[id^="product-row-"]');
            if (remaining.length === 0) {
                document.getElementById('productsTableBody').innerHTML = `
                    <tr id="emptyProductsRow">
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data produk di database.</td>
                    </tr>
                `;
            }

            updateProductStatsUI(data.stats);
            renderProductPagination();

            hideZzModal('deleteProductModal');
            showZzToast('Berhasil Delete Product', `Produk "${targetName}" telah dihapus dari katalog.`);
        } catch (err) {
            showZzToast('Error Jaringan', 'Terjadi kesalahan saat menghapus data.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Ya, Hapus';
        }
    }

    // FILTER & SEARCH PRODUCT
    function selectProductCategoryFilter(value, label, el) {
        document.getElementById('productCategoryFilter').value = value;
        document.getElementById('productCategoryFilterLabel').textContent = label;

        document.querySelectorAll('.zz-filter-prod-cat').forEach(btn => btn.classList.remove('active'));
        if (el) el.classList.add('active');

        filterProductsTable();
    }

    function filterProductsTable() {
        applyProductFilters(true);
    }

    function applyProductFilters(resetPage = true) {
        const keyword = document.getElementById('productSearchInput').value.toLowerCase().trim();
        const catFilter = document.getElementById('productCategoryFilter').value;
        const rows = document.querySelectorAll('#productsTableBody tr[id^="product-row-"]');

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const slug = row.dataset.slug || '';
            const desc = row.dataset.desc || '';
            const category = row.dataset.category || '';

            const matchKeyword = name.includes(keyword) || slug.includes(keyword) || desc.includes(keyword);
            const matchCat = catFilter === 'all' || category === catFilter;

            row.dataset.filtered = (matchKeyword && matchCat) ? '1' : '0';
        });

        if (resetPage) productCurrentPage = 1;
        renderProductPagination();
    }
</script>
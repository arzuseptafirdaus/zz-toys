<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0 border border-dark border-2">
            <div class="modal-header bg-dark text-white rounded-0 border-bottom border-dark py-3 px-4">
                <h5 class="modal-title font-oswald text-uppercase fw-bold" id="createProductModalLabel" style="letter-spacing: 1px;">
                    <i class="fa-solid fa-box-open me-2"></i> Tambah Product Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="createProductForm" onsubmit="submitCreateProduct(event)" enctype="multipart/form-data">
                <div class="modal-body py-3 px-4 bg-white">
                    <div id="createProductErrors" class="p-2 mb-3 bg-white border border-dark text-dark small font-montserrat d-none"></div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Nama Product *</label>
                        <input type="text" id="createProductName" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Hot Wheels Nissan Skyline GT-R R34" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Kategori *</label>
                            @php
                                $defaultCat = $productCategories[0] ?? 'best_seller';
                            @endphp
                            <input type="hidden" id="createProductCategory" value="{{ $defaultCat }}">
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                                        type="button"
                                        id="createProductCategoryBtn"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <span id="createProductCategoryLabel">{{ strtoupper(str_replace('_', ' ', $defaultCat)) }}</span>
                                </button>
                                <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="createProductCategoryBtn">
                                    @foreach($productCategories as $idx => $cat)
                                        <li>
                                            <button type="button"
                                                    data-cat-val="{{ $cat }}"
                                                    onclick="selectCreateProductCategory('{{ $cat }}', '{{ strtoupper(str_replace('_', ' ', $cat)) }}', this)"
                                                    class="dropdown-item zz-role-option zz-create-prod-cat {{ $idx === 0 ? 'active' : '' }} rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                                {{ strtoupper(str_replace('_', ' ', $cat)) }}
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Harga (Rp) *</label>
                            <input type="number" id="createProductPrice" min="0" class="form-control rounded-0 border-dark font-montserrat small py-2" placeholder="Contoh: 150000" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-5">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Stok Unit *</label>
                            <input type="number" id="createProductStock" min="0" value="10" class="form-control rounded-0 border-dark font-montserrat small py-2" required>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Foto Product (Opsional)</label>
                            <input type="file" id="createProductImage" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewProductImage(this, 'createProductPreviewBox', 'createProductPreviewImg')" class="form-control rounded-0 border-dark font-montserrat small">
                        </div>
                    </div>

                    <div id="createProductPreviewBox" class="mb-2 d-none">
                        <div class="d-inline-flex align-items-center gap-2 p-1 border border-dark bg-white">
                            <img id="createProductPreviewImg" src="" alt="Preview" style="width: 48px; height: 48px; object-fit: cover;">
                            <span class="font-oswald text-uppercase small text-dark pe-2">Preview Foto</span>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Deskripsi Product *</label>
                        <textarea id="createProductDescription" rows="3" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Tulis spesifikasi skala, bahan diecast, kondisi box, dll..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white rounded-0 border-top border-dark py-2 px-4">
                    <button type="button" class="btn btn-outline-dark rounded-0 font-oswald text-uppercase px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="createProductSubmitBtn" class="btn btn-dark rounded-0 font-oswald text-uppercase px-4 fw-semibold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-0 border border-dark border-2">
            <div class="modal-header bg-dark text-white rounded-0">
                <h6 class="modal-title font-oswald text-uppercase fw-bold m-0" style="letter-spacing: 0.5px;">
                    <i class="fa-solid fa-trash-can me-1"></i> Konfirmasi Hapus
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-white">
                <div class="mx-auto mb-3 bg-light border border-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-triangle-exclamation fs-4 text-dark"></i>
                </div>
                <p class="font-montserrat small text-secondary mb-1">Yakin ingin menghapus produk:</p>
                <p id="deleteProductTargetName" class="font-oswald text-uppercase fw-bold text-dark fs-6 mb-0"></p>
                <input type="hidden" id="deleteProductTargetId">
            </div>
            <div class="modal-footer bg-light rounded-0 border-top border-dark justify-content-center">
                <button type="button" class="btn btn-outline-dark btn-sm rounded-0 font-oswald text-uppercase px-3" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="confirmDeleteProductBtn" onclick="confirmDeleteProduct()" class="btn btn-dark btn-sm rounded-0 font-oswald text-uppercase px-3 fw-semibold">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
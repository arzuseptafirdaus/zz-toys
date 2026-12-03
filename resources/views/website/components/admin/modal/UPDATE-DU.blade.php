<div class="modal fade" id="updateUserModal" tabindex="-1" aria-labelledby="updateUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0 border border-dark border-2">
            <div class="modal-header bg-dark text-white rounded-0 border-bottom border-dark py-3 px-4">
                <h5 class="modal-title font-oswald text-uppercase fw-bold" id="updateUserModalLabel" style="letter-spacing: 1px;">
                    <i class="fa-solid fa-user-pen me-2"></i> Edit Data User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="updateUserForm" onsubmit="submitUpdateUser(event)">
                <div class="modal-body py-3 px-4 bg-white">
                    <input type="hidden" id="editUserId">
                    <div id="updateFormErrors" class="p-2 mb-3 bg-white border border-dark text-dark small font-montserrat d-none"></div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Nama Lengkap *</label>
                        <input type="text" id="editUserName" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Arzu Septa" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Alamat Email *</label>
                        <input type="email" id="editUserEmail" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: arzusepta@gmail.com" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Role Akun *</label>
                            <input type="hidden" id="editUserRole" value="user">
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                                        type="button"
                                        id="editRoleDropdownBtn"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <span id="editRoleLabel">User (Pembeli)</span>
                                </button>
                                <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="editRoleDropdownBtn">
                                    <li>
                                        <button type="button" data-role-val="user" onclick="selectEditRole('user', 'User (Pembeli)', this)" class="dropdown-item zz-role-option zz-edit-role-option rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            User (Pembeli)
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" data-role-val="admin" onclick="selectEditRole('admin', 'Admin (Pengelola)', this)" class="dropdown-item zz-role-option zz-edit-role-option rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            Admin (Pengelola)
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Password Baru</label>
                            <input type="password" id="editUserPassword" class="form-control rounded-0 border-dark font-montserrat small py-2" placeholder="Opsional (min. 6)">
                            <small class="text-muted d-block mt-1" style="font-size: 11px;">Kosongkan jika tidak diubah.</small>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="editUserPhone" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: 089514802502">
                    </div>

                    <div class="mb-0">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Alamat Lengkap</label>
                        <textarea id="editUserAddress" rows="2" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Jl. Cagar Alam Selatan, Depok"></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white rounded-0 border-top border-dark py-2 px-4">
                    <button type="button" class="btn btn-outline-dark rounded-0 font-oswald text-uppercase px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="updateUserSubmitBtn" class="btn btn-dark rounded-0 font-oswald text-uppercase px-4 fw-semibold">
                        <i class="fa-solid fa-check me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
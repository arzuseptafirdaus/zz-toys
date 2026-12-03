<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0 border border-dark border-2">
            <div class="modal-header bg-dark text-white rounded-0 border-bottom border-dark py-3 px-4">
                <h5 class="modal-title font-oswald text-uppercase fw-bold" id="createUserModalLabel" style="letter-spacing: 1px;">
                    <i class="fa-solid fa-user-plus me-2"></i> Tambah User Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="createUserForm" onsubmit="submitCreateUser(event)">
                <div class="modal-body py-3 px-4 bg-white">
                    <div id="createFormErrors" class="p-2 mb-3 bg-white border border-dark text-dark small font-montserrat d-none"></div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Nama Lengkap *</label>
                        <input type="text" id="createUserName" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Arzu Septa" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Alamat Email *</label>
                        <input type="email" id="createUserEmail" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: arzusepta@gmail.com" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Role Akun *</label>
                            <input type="hidden" id="createUserRole" value="user">
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                                        type="button"
                                        id="createRoleDropdownBtn"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <span id="createRoleLabel">User (Pembeli)</span>
                                </button>
                                <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0 shadow-sm" aria-labelledby="createRoleDropdownBtn">
                                    <li>
                                        <button type="button" data-role-val="user" onclick="selectCreateRole('user', 'User (Pembeli)', this)" class="dropdown-item zz-role-option zz-create-role-option active rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            User (Pembeli)
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" data-role-val="admin" onclick="selectCreateRole('admin', 'Admin (Pengelola)', this)" class="dropdown-item zz-role-option zz-create-role-option rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            Admin (Pengelola)
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Password *</label>
                            <input type="password" id="createUserPassword" class="form-control rounded-0 border-dark font-montserrat small py-2" placeholder="Minimal 6 karakter" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="createUserPhone" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: 089514802502">
                    </div>

                    <div class="mb-0">
                        <label class="form-label font-oswald text-uppercase small fw-bold mb-1">Alamat Lengkap</label>
                        <textarea id="createUserAddress" rows="2" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Jl. Cagar Alam Selatan, Depok"></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white rounded-0 border-top border-dark py-2 px-4">
                    <button type="button" class="btn btn-outline-dark rounded-0 font-oswald text-uppercase px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="createUserSubmitBtn" class="btn btn-dark rounded-0 font-oswald text-uppercase px-4 fw-semibold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
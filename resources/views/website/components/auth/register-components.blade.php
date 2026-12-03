<div class="container py-4">
    <div class="row g-5 align-items-center justify-content-between">
        <div class="col-lg-5">
            <span class="category-badge mb-3 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 12px;">
                Official Toy Destination
            </span>
            <h1 class="fw-bold text-uppercase font-black-ops mb-3 text-dark" style="font-size: 3.4rem; line-height: 1.05; letter-spacing: -1px;">
                GABUNG DI ZZ TOYS
            </h1>
            <p class="text-secondary font-montserrat mb-4" style="font-size: 0.98rem; line-height: 1.7;">
                Daftarkan akun untuk mengakses katalog mainan edukatif ZZ Toys, atau masuk sebagai pengelola toko.
            </p>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 border border-dark bg-white h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px;">
                                <i class="fa-solid fa-tags"></i>
                            </div>
                            <h3 class="h6 font-oswald text-uppercase fw-bold m-0">Harga Terjangkau</h3>
                        </div>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Penawaran harga spesial terbaik untuk seluruh koleksi mainan pilihan.
                        </p>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 border border-dark bg-white h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px;">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                            <h3 class="h6 font-oswald text-uppercase fw-bold m-0">Hadiah & Event</h3>
                        </div>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Promo kejutan, bonus koleksi, dan event seru rutin untuk member aktif.
                        </p>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 border border-dark bg-white h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px;">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h3 class="h6 font-oswald text-uppercase fw-bold m-0">100% Original</h3>
                        </div>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Produk terkurasi aman, berkualitas tinggi, dan non-toxic untuk anak.
                        </p>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="p-3 border border-dark bg-white h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px;">
                                <i class="fa-solid fa-truck-fast"></i>
                            </div>
                            <h3 class="h6 font-oswald text-uppercase fw-bold m-0">Proses Cepat</h3>
                        </div>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Cek stok real-time dan pemesanan langsung terhubung ke tim toko.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="p-4 p-md-5 border border-dark bg-white">
                <div class="d-flex justify-content-between align-items-center border-bottom border-dark pb-3 mb-4">
                    <div>
                        <h2 class="h6 font-press-start text-uppercase fw-bold m-0" style="font-size: 0.95rem;">
                            ZZ TOYS ACCOUNT
                        </h2>
                        <span class="font-oswald text-uppercase text-muted small">Pilih Jenis Akun & Lengkapi Data</span>
                    </div>
                    <img src="{{ asset('images/logo-web-zz.png') }}" alt="ZZ Toys" style="height: 42px; width: auto;">
                </div>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'user') }}">
                    <div class="mb-4">
                        <label class="form-label font-oswald text-uppercase fw-bold small text-dark d-block mb-2">
                            Daftar Sebagai:
                        </label>
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" id="btnRoleUser" onclick="selectRole('user')"
                                        class="btn btn-dark rounded-0 w-100 py-2 font-oswald text-uppercase fw-semibold">
                                    <i class="fa-solid fa-bag-shopping me-2"></i> Pembeli
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" id="btnRoleAdmin" onclick="selectRole('admin')"
                                        class="btn btn-outline-dark rounded-0 w-100 py-2 font-oswald text-uppercase fw-semibold">
                                    <i class="fa-solid fa-user-shield me-2"></i> Admin
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Username / Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control rounded-0 font-montserrat py-2 border-dark @error('name') is-invalid @enderror"
                                   placeholder="Masukkan nama Anda" required autofocus>
                            @error('name')
                                <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control rounded-0 font-montserrat py-2 border-dark @error('email') is-invalid @enderror"
                                   placeholder="contoh@email.com" required>
                            @error('email')
                                <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Field Tambahan Khusus Role Admin --}}
                    <div id="adminExtraFields" class="d-none border border-dark bg-light p-3 mb-3">
                        <span class="badge bg-dark rounded-0 font-oswald text-uppercase mb-2" style="font-size: 10px; letter-spacing: 1px;">
                            <i class="fa-solid fa-lock me-1"></i> Verifikasi Keamanan Admin
                        </span>

                        <div class="mb-3">
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" id="phoneInput" value="{{ old('phone') }}"
                                   class="form-control rounded-0 font-montserrat py-2 border-dark bg-white @error('phone') is-invalid @enderror"
                                   placeholder="Contoh: 089514802502">
                            @error('phone')
                                <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Alamat Rumah Lengkap</label>
                            <textarea name="address" id="addressInput" rows="2"
                                      class="form-control rounded-0 font-montserrat border-dark bg-white @error('address') is-invalid @enderror"
                                      placeholder="Masukkan alamat domisili lengkap">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Password</label>
                            <input type="password" name="password"
                                   class="form-control rounded-0 font-montserrat py-2 border-dark @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter" required>
                            @error('password')
                                <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control rounded-0 font-montserrat py-2 border-dark"
                                   placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark rounded-0 px-4 py-3 font-oswald text-uppercase fw-semibold w-100 mb-3">
                        <i class="fa-solid fa-user-plus me-2"></i> Daftar Sekarang
                    </button>

                    <div class="text-center pt-3 border-top">
                        <span class="font-montserrat small text-muted">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-underline font-oswald text-uppercase ms-1">
                                Login di Sini
                            </a>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRole(role) {
        const roleInput = document.getElementById('roleInput');
        const btnUser = document.getElementById('btnRoleUser');
        const btnAdmin = document.getElementById('btnRoleAdmin');
        const extraFields = document.getElementById('adminExtraFields');
        const phoneInput = document.getElementById('phoneInput');
        const addressInput = document.getElementById('addressInput');

        roleInput.value = role;

        if (role === 'admin') {
            btnAdmin.classList.remove('btn-outline-dark');
            btnAdmin.classList.add('btn-dark');
            btnUser.classList.remove('btn-dark');
            btnUser.classList.add('btn-outline-dark');

            extraFields.classList.remove('d-none');
            phoneInput.required = true;
            addressInput.required = true;
        } else {
            btnUser.classList.remove('btn-outline-dark');
            btnUser.classList.add('btn-dark');
            btnAdmin.classList.remove('btn-dark');
            btnAdmin.classList.add('btn-outline-dark');

            extraFields.classList.add('d-none');
            phoneInput.required = false;
            addressInput.required = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        selectRole(document.getElementById('roleInput').value || 'user');
    });
</script>
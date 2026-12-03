<div class="container py-4">
    <div class="row g-5 align-items-center justify-content-between">
        {{-- Kolom Kiri --}}
        <div class="col-lg-5">
            <span class="category-badge mb-3 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 12px;">
                Authentication Portal
            </span>
            <h1 class="fw-bold text-uppercase font-black-ops mb-3 text-dark" style="font-size: 3.4rem; line-height: 1.05; letter-spacing: -1px;">
                SELAMAT DATANG KEMBALI
            </h1>
            <p class="text-secondary font-montserrat mb-4" style="font-size: 0.98rem; line-height: 1.7;">
                Masuk ke akun ZZ Toys Anda untuk menjelajahi katalog mainan atau mengelola sistem toko.
            </p>

            <div class="p-3 border border-dark bg-white mb-3">
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <div>
                        <h3 class="h6 font-oswald text-uppercase fw-bold m-0">Akses Pembeli</h3>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Jelajahi seluruh kategori mainan, cek stok, dan pesan langsung.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-3 border border-dark bg-white">
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <div>
                        <h3 class="h6 font-oswald text-uppercase fw-bold m-0">Akses Administrator</h3>
                        <p class="font-montserrat text-muted mb-0" style="font-size: 12px;">
                            Kelola data produk mainan, user, event, dan laporan toko.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Login --}}
        <div class="col-lg-6">
            <div class="p-4 p-md-5 border border-dark bg-white">
                <div class="d-flex justify-content-between align-items-center border-bottom border-dark pb-3 mb-4">
                    <div>
                        <h2 class="h6 font-press-start text-uppercase fw-bold m-0" style="font-size: 0.95rem;">
                            SIGN IN
                        </h2>
                        <span class="font-oswald text-uppercase text-muted small">Masuk Menggunakan Akun Terdaftar</span>
                    </div>
                    <img src="{{ asset('images/logo-web-zz.png') }}" alt="ZZ Toys" style="height: 42px; width: auto;">
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control rounded-0 font-montserrat py-2 border-dark @error('email') is-invalid @enderror"
                               placeholder="Masukkan email terdaftar" required autofocus>
                        @error('email')
                            <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-oswald text-uppercase fw-bold small text-dark">Password</label>
                        <input type="password" name="password"
                               class="form-control rounded-0 font-montserrat py-2 border-dark @error('password') is-invalid @enderror"
                               placeholder="Masukkan password Anda" required>
                        @error('password')
                            <div class="invalid-feedback font-montserrat small">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark rounded-0 px-4 py-3 font-oswald text-uppercase fw-semibold w-100 mb-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
                    </button>

                    <div class="text-center pt-3 border-top">
                        <span class="font-montserrat small text-muted">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-underline font-oswald text-uppercase ms-1">
                                Daftar Sekarang
                            </a>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
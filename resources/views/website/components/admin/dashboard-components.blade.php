<style>
    .zz-module-card {
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .zz-module-card:hover {
        transform: translateY(-3px);
        box-shadow: 6px 6px 0px #000000;
    }
    .zz-rule-item {
        transition: background-color 0.15s ease;
    }
    .zz-rule-item:hover {
        background-color: #f8f9fa;
    }
</style>

<div class="container-fluid px-0">
    {{-- 1. Banner Sambutan Admin (Full-Width Proporsional) --}}
    <div class="p-4 border border-dark bg-white mb-4">
        <h1 class="fw-bold text-uppercase font-black-ops text-dark mb-2" style="font-size: 2.25rem; line-height: 1.1; letter-spacing: -0.5px;">
            SELAMAT DATANG, {{ strtoupper(Auth::user()->name ?? 'ADMIN') }}!
        </h1>
        <p class="font-montserrat text-secondary mb-0" style="font-size: 14px; line-height: 1.65;">
            Selamat bertugas di panel kendali utama <strong class="text-dark">ZZ Toys Management System</strong>. Melalui dashboard ini, tim admin dapat mengelola hak akses pengguna, mengatur publikasi banner pengumuman & promo aktif, serta memperbarui katalog stok produk secara <em>real-time</em>.
        </p>
    </div>

    {{-- 2. Aturan & SOP Operasional Admin (Admin Rules) --}}
    <div class="p-4 border border-dark bg-white mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom border-dark pb-3 mb-3">
            <div>
                <span class="font-oswald text-uppercase text-muted small fw-bold d-block" style="letter-spacing: 1.5px;">
                    Standard Operating Procedure
                </span>
                <h2 class="h6 font-press-start text-uppercase fw-bold text-dark m-0 mt-1" style="font-size: 0.88rem;">
                    ATURAN & PEDOMAN ADMIN
                </h2>
            </div>
            <span class="badge bg-black text-white rounded-0 font-oswald text-uppercase px-3 py-2" style="font-size: 11px; letter-spacing: 1px;">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> Wajib Dipatuhi
            </span>
        </div>

        <div class="row g-3">
            {{-- Rule 01 --}}
            <div class="col-md-6">
                <div class="p-3 border border-dark h-100 zz-rule-item d-flex align-items-start gap-3">
                    <div class="bg-black text-white font-oswald fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 14px;">
                        01
                    </div>
                    <div>
                        <h3 class="font-oswald text-uppercase fw-bold text-dark mb-1" style="font-size: 14px; letter-spacing: 0.5px;">
                            Verifikasi Role & Keamanan Akun
                        </h3>
                        <p class="font-montserrat text-secondary mb-0" style="font-size: 12.5px; line-height: 1.55;">
                            Pastikan hanya personel berwenang yang diberikan role <strong class="text-dark">Admin</strong>. Hindari menghapus akun utama yang sedang aktif digunakan agar sesi sistem tidak terputus.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Rule 02 --}}
            <div class="col-md-6">
                <div class="p-3 border border-dark h-100 zz-rule-item d-flex align-items-start gap-3">
                    <div class="bg-black text-white font-oswald fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 14px;">
                        02
                    </div>
                    <div>
                        <h3 class="font-oswald text-uppercase fw-bold text-dark mb-1" style="font-size: 14px; letter-spacing: 0.5px;">
                            Kurasi Pengumuman & Banner Event
                        </h3>
                        <p class="font-montserrat text-secondary mb-0" style="font-size: 12.5px; line-height: 1.55;">
                            Periksa kembali ejaan judul, tautan tombol CTA, dan resolusi banner sebelum mengaktifkan status <strong class="text-dark">ON</strong>. Segera matikan (<strong class="text-dark">OFF</strong>) promo yang sudah kedaluwarsa.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Rule 03 --}}
            <div class="col-md-6">
                <div class="p-3 border border-dark h-100 zz-rule-item d-flex align-items-start gap-3">
                    <div class="bg-black text-white font-oswald fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 14px;">
                        03
                    </div>
                    <div>
                        <h3 class="font-oswald text-uppercase fw-bold text-dark mb-1" style="font-size: 14px; letter-spacing: 0.5px;">
                            Akurasi Harga, Stok & Kategori Produk
                        </h3>
                        <p class="font-montserrat text-secondary mb-0" style="font-size: 12.5px; line-height: 1.55;">
                            Setiap perubahan harga dan jumlah stok langsung tampil di halaman pembeli. Pastikan kategori sesuai dan segera restock item yang berada di batas <strong class="text-dark">&le; 5 unit</strong>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Rule 04 --}}
            <div class="col-md-6">
                <div class="p-3 border border-dark h-100 zz-rule-item d-flex align-items-start gap-3">
                    <div class="bg-black text-white font-oswald fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 14px;">
                        04
                    </div>
                    <div>
                        <h3 class="font-oswald text-uppercase fw-bold text-dark mb-1" style="font-size: 14px; letter-spacing: 0.5px;">
                            Arsip Laporan & Kebersihan Database
                        </h3>
                        <p class="font-montserrat text-secondary mb-0" style="font-size: 12.5px; line-height: 1.55;">
                            Gunakan fitur <strong class="text-dark">Export PDF</strong> secara berkala untuk dokumentasi data pengguna, event, maupun stok katalog sebelum melakukan penghapusan data massal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Pintasan Modul Pengelolaan (3 Kotak di Bawah) --}}
    <div class="mb-2 d-flex justify-content-between align-items-center">
        <span class="font-oswald text-uppercase fw-bold text-dark small" style="letter-spacing: 1.5px;">
            <i class="fa-solid fa-grid-2 me-1"></i> Pintasan Modul Pengelolaan
        </span>
        <span class="font-montserrat text-muted" style="font-size: 11px;">Pilih modul untuk mulai mengelola data</span>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex flex-column justify-content-between zz-module-card">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-oswald text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Modul 01</span>
                        <span class="bg-black text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fa-solid fa-users small"></i>
                        </span>
                    </div>
                    <h3 class="h4 font-black-ops text-uppercase text-dark mt-1 mb-2">Data Users</h3>
                    <p class="font-montserrat text-secondary small mb-0" style="line-height: 1.6;">
                        Total akun admin & pembeli, tambah user baru tanpa logout, edit role, dan hapus akun.
                    </p>
                </div>
                <button type="button" onclick="switchAdminPanel('users')" class="btn btn-dark rounded-0 font-oswald text-uppercase fw-semibold py-2 w-100" style="background-color: #000000; letter-spacing: 0.5px;">
                    Buka Data Users <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex flex-column justify-content-between zz-module-card">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-oswald text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Modul 02</span>
                        <span class="bg-black text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fa-solid fa-bullhorn small"></i>
                        </span>
                    </div>
                    <h3 class="h4 font-black-ops text-uppercase text-dark mt-1 mb-2">Data Event</h3>
                    <p class="font-montserrat text-secondary small mb-0" style="line-height: 1.6;">
                        Publikasi pengumuman acara, promo diskon, dan info hadiah untuk halaman pembeli.
                    </p>
                </div>
                <button type="button" onclick="switchAdminPanel('events')" class="btn btn-dark rounded-0 font-oswald text-uppercase fw-semibold py-2 w-100" style="background-color: #000000; letter-spacing: 0.5px;">
                    Buka Data Event <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 border border-dark bg-white h-100 d-flex flex-column justify-content-between zz-module-card">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-oswald text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Modul 03</span>
                        <span class="bg-black text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fa-solid fa-boxes-stacked small"></i>
                        </span>
                    </div>
                    <h3 class="h4 font-black-ops text-uppercase text-dark mt-1 mb-2">Data Product</h3>
                    <p class="font-montserrat text-secondary small mb-0" style="line-height: 1.6;">
                        Kelola 30+ katalog mainan dengan filter kategori, pencarian, CRUD AJAX, dan laporan PDF.
                    </p>
                </div>
                <button type="button" onclick="switchAdminPanel('products')" class="btn btn-dark rounded-0 font-oswald text-uppercase fw-semibold py-2 w-100" style="background-color: #000000; letter-spacing: 0.5px;">
                    Buka Data Product <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</div>
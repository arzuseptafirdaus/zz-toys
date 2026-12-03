<div class="container my-5 pt-5" style="margin-top: 90px !important;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb font-oswald text-uppercase small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">Katalog</a></li>
            <li class="breadcrumb-item active text-dark" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="card border-0 rounded-0 bg-light shadow-sm overflow-hidden" style="height: 450px;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
            </div>
        </div>

        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-dark rounded-0 px-3 py-2 font-oswald text-uppercase" style="font-size: 12px;">
                    {{ $product->category ?? 'Eksklusif' }}
                </span>
                <span class="text-muted font-oswald fw-semibold" style="font-size: 14px;">
                    Stok Tersedia: <span class="text-dark fw-bold">{{ $product->stock ?? 15 }}</span> Pcs
                </span>
            </div>

            <h1 class="fw-bold text-uppercase font-montserrat mb-3" style="font-size: 2rem;">
                {{ $product->name }}
            </h1>

            <div class="mb-4">
                <span class="text-dark fw-bold font-oswald" style="font-size: 1.75rem;">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
            </div>

            <div class="mb-4 font-montserrat text-secondary" style="line-height: 1.8;">
                <p>
                    {{ $product->description ?? 'Nikmati keseruan bermain tanpa batas dengan produk original berkualitas tinggi dari ZZ Toys. Dirancang khusus untuk memberikan kenyamanan, keamanan, serta menunjang kreativitas dan keceriaan buah hati Anda setiap hari.' }}
                </p>
            </div>

            <div class="mb-4">
                <label class="form-label font-oswald text-uppercase fw-bold small text-dark d-block mb-2">
                    Informasi Warna & Varian:
                </label>
                <div class="d-flex gap-2 flex-wrap mb-2">
                    <span class="badge border border-dark text-dark rounded-0 px-3 py-2 font-montserrat fw-normal" style="font-size: 12px;">
                        <i class="fa-solid fa-palette me-1"></i> Multi-Color / Bervariasi
                    </span>
                    <span class="badge border border-secondary text-secondary rounded-0 px-3 py-2 font-montserrat fw-normal" style="font-size: 12px;">
                        Tergantung Stok Toko
                    </span>
                </div>
                <small class="text-muted font-montserrat d-block" style="font-size: 11px;">
                    Tersedia beberapa pilihan warna/karakter. Silakan request atau tanyakan ketersediaan warna via WhatsApp saat memesan.
                </small>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-3 pt-3 border-top">
                <a href="https://wa.me/6289514802502?text=Halo%20ZZ%20Toys,%20saya%20tertarik%20untuk%20memesan%20produk%20{{ urlencode($product->name) }}%20dan%20ingin%20tanya%20ketersediaan%20warna" target="_blank" class="btn btn-dark rounded-0 px-4 py-3 font-oswald text-uppercase fw-semibold flex-grow-1 text-center">
                    <i class="fa-brands fa-whatsapp me-2"></i> Pesan Sekarang
                </a>
                
                <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-0 px-4 py-3 font-oswald text-uppercase fw-semibold text-center">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Home
                </a>
            </div>
        </div>
    </div>
</div>
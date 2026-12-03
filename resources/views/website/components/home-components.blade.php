<div>
    <style>
        .hero-section {
            background-color: #ffffff;
            padding: 80px 0;
            min-height: 500px;
            display: flex;
            align-items: center;
        }
        .hero-content {
            padding: 20px 0;
        }
        .hero-logo img {
            max-width: 100%;
            height: auto;
        }
    </style>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 text-center d-none d-lg-block mb-4 mb-lg-0">
                    <div class="hero-logo">
                        <img src="{{ asset('images/logo-web-zz.png') }}" alt="Web Logo" style="max-width: 350px;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="category-badge mb-3 font-oswald text-white d-inline-block px-2 py-1 bg-dark text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Official Toy Destination</span>
                    <h1 class="font-black-ops text-uppercase mb-3 text-dark" style="font-size: 5.9rem; line-height: 1.1;">ZAKA ZAKY TOYS</h1>
                    
                    <p class="text-secondary lead mb-4 font-montserrat" style="font-size: 1.05rem; line-height: 1.6;">
                        Pusat koleksi mainan original dan edukatif terlengkap di Depok. Kami menghadirkan ragam pilihan berkualitas tinggi untuk keceriaan dan tumbuh kembang buah hati Anda.
                    </p>

                    <div class="row g-3 mb-4 font-oswald text-uppercase" style="font-size: 13px;">
                        <div class="col-6 col-md-3">
                            <div class="p-2 border border-dark bg-light text-dark rounded-0">
                                <i class="fa-solid fa-tags me-1"></i> Special Price
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border border-dark bg-light text-dark rounded-0">
                                <i class="fa-solid fa-credit-card me-1"></i> Easy Payment
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border border-dark bg-light text-dark rounded-0">
                                <i class="fa-solid fa-truck-fast me-1"></i> Fast Delivery
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border border-dark bg-light text-dark rounded-0">
                                <i class="fa-solid fa-shield-halved me-1"></i> 100% Original
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('products.index') }}" class="btn btn-dark font-oswald rounded-0 px-5 py-3 fw-bold">
                        Lihat Produk  <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>
    @include('website.components.brand-loop-components')
    @include('website.components.about-components')
    @include('website.components.store-components')
    <main class="container my-5 py-3">

        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
                <div>
                    <span class="text-uppercase small fw-bold text-muted tracking-widest font-oswald">Koleksi Terpopuler</span>
                    <h2 class="h3 fw-bold m-0 text-uppercase font-press-start" style="font-size: 1.5rem;">Best Seller </h2>
                </div>
                <a href="{{ route('products.index', ['category' => 'best_seller']) }}" class="text-dark text-decoration-none fw-semibold small font-oswald">Lihat Semua &rarr;</a>
            </div>
            <div class="row g-4">
                @foreach($bestSellers as $product)
                    <div class="col-md-3 d-flex">
                        <div class="card card-custom h-100 w-100 d-flex flex-column">
                            <div style="height: 200px; background-color: #f9f9f9;" class="d-flex align-items-center justify-content-center overflow-hidden border-bottom flex-shrink-0">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between p-3 flex-grow-1">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted font-oswald" style="font-size: 11px; text-transform: uppercase;">Best Seller</span>
                                        <span class="text-muted font-oswald fw-semibold" style="font-size: 11px;">Stok: {{ $product->stock ?? 10 }}</span>
                                    </div>
                                    <h5 class="card-title fs-6 mb-2 fw-bold font-montserrat">{{ $product->name }}</h5>
                                    <p class="text-dark fw-bold mb-3 font-oswald">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-dark btn-sm rounded-0 w-100 text-uppercase fw-semibold font-oswald mt-auto" style="font-size: 12px;">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
                <div>
                    <span class="text-uppercase small fw-bold text-muted tracking-widest font-oswald">Koleksi Aksi & Petualangan</span>
                    <h2 class="h3 fw-bold m-0 text-uppercase font-press-start" style="font-size: 1.5rem;">Mainan Laki-laki</h2>
                </div>
                <a href="{{ route('products.index', ['category' => 'mainan_laki']) }}" class="text-dark text-decoration-none fw-semibold small font-oswald">Lihat Semua &rarr;</a>
            </div>
            <div class="row g-4">
                @foreach($mainanLaki as $product)
                    <div class="col-md-3 d-flex">
                        <div class="card card-custom h-100 w-100 d-flex flex-column">
                            <div style="height: 200px; background-color: #f9f9f9;" class="d-flex align-items-center justify-content-center overflow-hidden border-bottom flex-shrink-0">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between p-3 flex-grow-1">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted font-oswald" style="font-size: 11px; text-transform: uppercase;">Mainan Laki-laki</span>
                                        <span class="text-muted font-oswald fw-semibold" style="font-size: 11px;">Stok: {{ $product->stock ?? 10 }}</span>
                                    </div>
                                    <h5 class="card-title fs-6 mb-2 fw-bold font-montserrat">{{ $product->name }}</h5>
                                    <p class="text-dark fw-bold mb-3 font-oswald">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-dark btn-sm rounded-0 w-100 text-uppercase fw-semibold font-oswald mt-auto" style="font-size: 12px;">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
                <div>
                    <span class="text-uppercase small fw-bold text-muted tracking-widest font-oswald">Koleksi Kreatif & Edukasi</span>
                    <h2 class="h3 fw-bold m-0 text-uppercase font-press-start" style="font-size: 1.5rem;">Mainan Perempuan</h2>
                </div>
                <a href="{{ route('products.index', ['category' => 'mainan_perempuan']) }}" class="text-dark text-decoration-none fw-semibold small font-oswald">Lihat Semua &rarr;</a>
            </div>
            <div class="row g-4">
                @foreach($mainanPerempuan as $product)
                    <div class="col-md-3 d-flex">
                        <div class="card card-custom h-100 w-100 d-flex flex-column">
                            <div style="height: 200px; background-color: #f9f9f9;" class="d-flex align-items-center justify-content-center overflow-hidden border-bottom flex-shrink-0">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between p-3 flex-grow-1">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center badge-container mb-1">
                                        <span class="text-muted font-oswald" style="font-size: 11px; text-transform: uppercase;">Mainan Perempuan</span>
                                        <span class="text-muted font-oswald fw-semibold" style="font-size: 11px;">Stok: {{ $product->stock ?? 10 }}</span>
                                    </div>
                                    <h5 class="card-title fs-6 mb-2 fw-bold font-montserrat">{{ $product->name }}</h5>
                                    <p class="text-dark fw-bold mb-3 font-oswald">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-dark btn-sm rounded-0 w-100 text-uppercase fw-semibold font-oswald mt-auto" style="font-size: 12px;">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

    </main>
    @include('website.components.event-popup-components')
</div>
<div class="container my-5 pt-5" style="margin-top: 90px !important;">
    <div class="row justify-content-center text-center mb-4">
        <div class="col-lg-8">
            <span class="category-badge mb-2 font-oswald text-uppercase px-3 py-1 bg-dark text-white d-inline-block" style="letter-spacing: 2px; font-size: 12px;">
                All Products Catalog
            </span>
            <h1 class="display-5 fw-bold text-uppercase font-black-ops my-2" style="font-size: 3.8rem; letter-spacing: -1px;">
                KATALOG MAINAN ZZ TOYS
            </h1>
            <p class="text-muted font-montserrat small mb-0">
                Temukan koleksi mainan edukatif, seru, dan 100% original sesuai kategori dan harga yang Anda inginkan.
            </p>
        </div>
    </div>

    <div class="card border-dark rounded-0 p-4 mb-5 bg-light">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label font-oswald text-uppercase fw-bold small text-dark mb-1">Cari Mainan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-dark rounded-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search" class="form-control rounded-0 border-dark font-montserrat py-2" placeholder="Nama produk..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label font-oswald text-uppercase fw-bold small text-dark mb-1">Kategori</label>
                    <select name="category" class="form-select rounded-0 border-dark font-montserrat py-2">
                        <option value="">Semua Kategori</option>
                        <option value="best_seller" {{ request('category') == 'best_seller' ? 'selected' : '' }}>Best Seller</option>
                        <option value="mainan_laki" {{ request('category') == 'mainan_laki' ? 'selected' : '' }}>Mainan Laki-laki</option>
                        <option value="mainan_perempuan" {{ request('category') == 'mainan_perempuan' ? 'selected' : '' }}>Mainan Perempuan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label font-oswald text-uppercase fw-bold small text-dark mb-1">Rentang Harga (Rp)</label>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="number" name="min_price" class="form-control rounded-0 border-dark font-montserrat py-2" placeholder="Min" value="{{ request('min_price') }}">
                        <span class="font-oswald">-</span>
                        <input type="number" name="max_price" class="form-control rounded-0 border-dark font-montserrat py-2" placeholder="Max" value="{{ request('max_price') }}">
                    </div>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark rounded-0 font-oswald text-uppercase py-2 flex-grow-1">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'min_price', 'max_price']))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-0 font-oswald text-uppercase py-2" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    @if($products->count() > 0)
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
            @foreach($products as $product)
                <div class="col">
                    <div class="card h-100 border-0 rounded-0 shadow-sm transition-card">
                        <div class="position-relative overflow-hidden bg-light" style="height: 240px;">
                            <img src="{{ $product->image_url }}" class="w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                            @if(isset($product->category))
                                <span class="badge bg-dark position-absolute top-0 start-0 m-2 rounded-0 font-oswald text-uppercase px-2 py-1" style="font-size: 10px;">
                                    {{ str_replace('_', ' ', $product->category) }}
                                </span>
                            @endif
                            <span class="badge bg-white text-dark border border-dark position-absolute top-0 end-0 m-2 rounded-0 font-oswald text-uppercase px-2 py-1 fw-bold" style="font-size: 10px;">
                                NEW
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h2 class="card-title h6 font-montserrat fw-bold text-uppercase text-dark text-truncate mb-2" title="{{ $product->name }}">
                                {{ $product->name }}
                            </h2>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-oswald fw-bold text-dark fs-5">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <span class="font-montserrat small text-secondary">
                                    Stok : <strong class="text-dark">{{ $product->stock ?? 0 }}</strong>
                                </span>
                            </div>
                            <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="btn btn-outline-dark rounded-0 font-oswald text-uppercase mt-auto py-2 w-100 fw-semibold">
                                Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white border-top border-dark py-4 mt-5">
            <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap justify-content-center gap-1">
                    @if ($products->onFirstPage())
                        <span class="btn btn-outline-secondary rounded-0 disabled px-3 py-1 font-oswald text-uppercase small" style="opacity: 0.4;">Prev</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="btn btn-outline-dark rounded-0 px-3 py-1 font-oswald text-uppercase small">Prev</a>
                    @endif

                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <a href="#" class="btn btn-dark rounded-0 px-3 py-1 font-oswald text-uppercase small active">{{ $page }}</a>
                        @else
                            <a href="{{ $url }}" class="btn btn-outline-dark rounded-0 px-3 py-1 font-oswald text-uppercase small">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="btn btn-outline-dark rounded-0 px-3 py-1 font-oswald text-uppercase small">Next</a>
                    @else
                        <span class="btn btn-outline-secondary rounded-0 disabled px-3 py-1 font-oswald text-uppercase small" style="opacity: 0.4;">Next</span>
                    @endif
                </div>

                <div class="text-secondary font-montserrat small">
                    Showing <span class="font-weight-bold text-dark">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> of <span class="font-weight-bold text-dark">{{ $products->total() }}</span> records
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 my-5 border bg-light">
            <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>
            <h3 class="h5 font-oswald text-uppercase fw-bold text-dark">Produk Tidak Ditemukan</h3>
            <p class="text-muted font-montserrat small mb-3">Tidak ada produk yang cocok dengan kata kunci atau filter harga/kategori pilihan Anda.</p>
            <a href="{{ route('products.index') }}" class="btn btn-dark rounded-0 font-oswald text-uppercase px-4 py-2">
                Lihat Semua Produk
            </a>
        </div>
    @endif
</div>
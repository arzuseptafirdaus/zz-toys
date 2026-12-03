<footer class="bg-white border-top mt-5">
    <div class="row g-0 align-items-center">
        <div class="col-lg-3 text-center p-4 bg-white d-flex align-items-center justify-content-center" style="min-height: 220px;">
            <img src="{{ asset('images/logo-web-zz.png') }}" alt="ZZ Toys Logo" class="img-fluid" style="max-height: 260px; width: auto; object-fit: contain;">
        </div>

        <div class="col-lg-9 px-4 py-5 px-md-5 border-start">
            <div class="row g-4 align-items-start">
                <div class="col-md-3">
                    <p class="fw-bold text-dark font-oswald text-uppercase small mb-3">Call Us</p>
                    <ul class="list-unstyled small text-secondary font-montserrat mb-3">
                        <li class="mb-1">Monday to Friday: 8am - 9pm</li>
                        <li>Weekend: 8am - 10pm</li>
                        <a href="tel:089514802502" class="d-block font-medium text-dark text-decoration-none fs-4 font-oswald mb-1 fw-bold">
                        089514802502
                    </a>
                    </ul>
                    

                    <ul class="list-unstyled d-flex gap-3 fs-2 mb-0">
                        <li><a href="https://wa.me/6289514802502" target="_blank" class="text-dark transition" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                        <li><a href="https://instagram.com/fredichoo" target="_blank" class="text-dark transition" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="https://facebook.com/arzuseptafirdaus" target="_blank" class="text-dark transition" title="Facebook"><i class="fa-brands fa-facebook"></i></a></li>
                        <li><a href="https://github.com/arzuseptafirdaus" target="_blank" class="text-dark transition" title="GitHub"><i class="fa-brands fa-github"></i></a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <p class="fw-bold text-dark font-oswald text-uppercase small mb-3">Kategori</p>
                    <ul class="list-unstyled space-y-2 small font-montserrat mb-0">
                        <li class="mb-2"><a href="{{ route('products.index', ['category' => 'best_seller']) }}" class="text-secondary text-decoration-none">Best Seller</a></li>
                        <li class="mb-2"><a href="{{ route('products.index', ['category' => 'mainan_laki']) }}" class="text-secondary text-decoration-none">Mainan Laki-laki</a></li>
                        <li class="mb-2"><a href="{{ route('products.index', ['category' => 'mainan_perempuan']) }}" class="text-secondary text-decoration-none">Mainan Perempuan</a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <p class="fw-bold text-dark font-oswald text-uppercase small mb-3">Tech Stack</p>
                    <ul class="list-unstyled space-y-2 small font-montserrat mb-0">
                        <li class="mb-2 text-secondary">PHP <i class="fa-brands fa-php ms-1"></i></li>
                        <li class="mb-2 text-secondary">Laravel 13 <i class="fa-brands fa-laravel ms-1"></i></li>
                        <li class="mb-2 text-secondary">Bootstrap 5 <i class="fa-brands fa-bootstrap ms-1"></i></li>
                        <li class="mb-2 text-secondary">SF | Engine <i class="fas fa-leaf ms-1"></i></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <p class="fw-bold text-dark font-oswald text-uppercase small mb-3">Address</p>
                    <p class="small text-secondary font-montserrat mb-0" style="line-height: 1.6;">
                        Jln Raya Cagaralam RT/RW 001/002 Pancoran Mas - Pancoran Mas Kota Depok Jawa Barat Indonesia
                    </p>
                </div>
            </div>

            <div class="mt-5 border-top pt-4 text-end">
                <p class="text-xs text-muted mb-0 font-montserrat">
                    &copy; 2026 ZZ Toys. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</footer>
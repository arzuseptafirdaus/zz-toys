<nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 tracking-wider text-uppercase font-press-start text-dark d-inline-flex align-items-center gap-2" href="{{ route('home') }}" style="letter-spacing: -2px;">
            <img src="{{ asset('images/logo-web-zz.png') }}" alt="Logo ZZ Toys" style="height: 40px; width: auto; object-fit: contain;">
            <span>ZZ</span>
            <span style="margin-left: 6px;">TOYS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-4 text-uppercase font-oswald fs-5 align-items-center">
                <li class="nav-item">
                    @include('website.components.theme-toggle')
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-normal nav-hover" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-normal nav-hover" href="{{ route('profile') }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-normal nav-hover" href="{{ route('products.index') }}">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-normal nav-hover" href="{{ route('contact') }}">Contact</a>
                </li>

                @auth
                    <li class="nav-item dropdown">
                        <button class="btn btn-outline-dark dropdown-toggle rounded-0 px-3 py-2 font-oswald text-uppercase fw-semibold d-inline-flex align-items-center gap-2"
                                type="button"
                                id="userMenuDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="font-size: 13px; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-user"></i>
                            <span>Hai, {{ Auth::user()->name }}</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end rounded-0 border border-dark p-2 shadow-sm mt-2" aria-labelledby="userMenuDropdown" style="min-width: 190px;">
                            <li class="px-2 py-1 border-bottom mb-2">
                                <span class="d-block font-oswald text-uppercase text-muted" style="font-size: 10px; letter-spacing: 1px;">Login Sebagai</span>
                                <span class="d-block font-montserrat text-dark fw-semibold text-truncate text-lowercase" style="font-size: 12px;">{{ Auth::user()->email }}</span>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm rounded-0 w-100 font-oswald text-uppercase fw-semibold py-2 text-start px-3">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
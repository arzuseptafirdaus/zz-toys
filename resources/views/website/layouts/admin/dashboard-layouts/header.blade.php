<header class="bg-white border-bottom border-dark py-3 px-4 flex-shrink-0">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="sidebarToggleBtn" class="btn btn-outline-dark rounded-0 d-lg-none px-3 py-1">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <span class="font-oswald text-uppercase text-muted d-block" style="font-size: 11px; letter-spacing: 1.5px;">
                    Zaka Zaky Toys • Management System
                </span>
                <span id="adminHeaderTitle" class="font-oswald text-uppercase fw-bold text-dark" style="font-size: 15px;">
                    @yield('header_title', 'Dashboard Overview')
                </span>
            </div>
        </div>

        @auth
            <div class="dropdown">
                <button class="btn btn-outline-dark dropdown-toggle rounded-0 px-3 py-2 font-oswald text-uppercase fw-semibold d-inline-flex align-items-center gap-2"
                        type="button"
                        id="adminMenuDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="font-size: 13px; letter-spacing: 0.5px;">
                    <span>Hai, {{ Auth::user()->name }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end rounded-0 border border-dark p-2 shadow-sm mt-2" aria-labelledby="adminMenuDropdown" style="min-width: 210px;">
                    <li class="px-2 py-1 border-bottom mb-2">
                        <span class="badge bg-dark rounded-0 font-oswald text-uppercase mb-1" style="font-size: 10px;">Administrator</span>
                        <span class="d-block font-montserrat text-dark fw-semibold text-truncate" style="font-size: 12px;">{{ Auth::user()->email }}</span>
                        @if(Auth::user()->phone)
                            <span class="d-block font-oswald text-muted small mt-1">
                                <i class="fa-solid fa-phone me-1"></i> {{ Auth::user()->phone }}
                            </span>
                        @endif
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
            </div>
        @endauth
    </div>
</header>
<style>
    #adminSidebar {
        background-color: #000000 !important;
        color: #ffffff !important;
        border-right: 1px solid #000000 !important;
    }

    #adminSidebar .zz-sidebar-divider {
        border-color: rgba(255, 255, 255, 0.18) !important;
    }

    #adminSidebar .admin-nav-btn {
        background-color: transparent;
        color: #d4d4d4 !important;
        transition: background-color 0.15s ease, color 0.15s ease, padding-left 0.15s ease;
    }

    #adminSidebar .admin-nav-btn:hover {
        background-color: rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
    }

    #adminSidebar .admin-nav-btn.bg-white {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    #adminSidebar .admin-nav-btn.bg-white:hover {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
</style>

<aside id="adminSidebar" class="bg-black text-white d-flex flex-column justify-content-between">
    <div>
        {{-- Brand Header --}}
        <div class="p-4 border-bottom zz-sidebar-divider">
            <button type="button" onclick="switchAdminPanel('dashboard')" class="btn p-0 border-0 text-start text-white d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-web-zz.png') }}" alt="Logo ZZ Toys" style="height: 36px; width: auto; background: #fff; padding: 3px;">
                <div>
                    <span class="d-block font-press-start text-uppercase text-white" style="font-size: 0.85rem; letter-spacing: -1px;">ZZ TOYS</span>
                    <span class="d-block font-oswald text-uppercase" style="font-size: 11px; letter-spacing: 1.5px; color: #a3a3a3;">Admin Control</span>
                </div>
            </button>
        </div>

        {{-- Menu Navigasi SPA (4 Panel) --}}
        <div class="p-3">
            <span class="d-block font-oswald text-uppercase px-3 mb-2" style="font-size: 11px; letter-spacing: 1.5px; color: #8c8c8c;">
                Menu Utama
            </span>

            <ul class="nav flex-column gap-1 font-oswald text-uppercase">
                <li class="nav-item">
                    <button type="button"
                            data-panel="dashboard"
                            onclick="switchAdminPanel('dashboard')"
                            class="nav-link admin-nav-btn w-100 text-start border-0 rounded-0 px-3 py-2 d-flex align-items-center gap-3 bg-white text-dark fw-bold"
                            style="font-size: 14px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-gauge-high" style="width: 18px;"></i>
                        <span>Dashboard</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button type="button"
                            data-panel="users"
                            onclick="switchAdminPanel('users')"
                            class="nav-link admin-nav-btn w-100 text-start border-0 rounded-0 px-3 py-2 d-flex align-items-center gap-3"
                            style="font-size: 14px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-users" style="width: 18px;"></i>
                        <span>Data Users</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button type="button"
                            data-panel="events"
                            onclick="switchAdminPanel('events')"
                            class="nav-link admin-nav-btn w-100 text-start border-0 rounded-0 px-3 py-2 d-flex align-items-center gap-3"
                            style="font-size: 14px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-bullhorn" style="width: 18px;"></i>
                        <span>Data Event</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button type="button"
                            data-panel="products"
                            onclick="switchAdminPanel('products')"
                            class="nav-link admin-nav-btn w-100 text-start border-0 rounded-0 px-3 py-2 d-flex align-items-center gap-3"
                            style="font-size: 14px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-boxes-stacked" style="width: 18px;"></i>
                        <span>Data Product</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    {{-- Footer Info Sidebar --}}
    <div class="p-3 border-top zz-sidebar-divider">
        <div class="p-2 border zz-sidebar-divider" style="background-color: #0a0a0a;">
            <span class="d-block font-oswald text-uppercase text-white" style="font-size: 11px; letter-spacing: 1px;">
                <i class="fa-solid fa-circle text-success me-1" style="font-size: 8px;"></i> Sistem Aktif
            </span>
            <span class="d-block font-montserrat" style="font-size: 11px; color: #a3a3a3;">
                SF | Engine • Laravel 13
            </span>
        </div>
    </div>
</aside>
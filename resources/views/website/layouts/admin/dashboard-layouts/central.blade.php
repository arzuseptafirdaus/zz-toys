<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ZZ Toys | Admin Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-favicon-web.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Bebas+Neue&family=Black+Ops+One&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&family=Press+Start+2P&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        .admin-shell {
            height: 100vh;
            overflow: hidden;
        }

        #adminSidebar {
            width: 260px;
            height: 100vh;
            flex-shrink: 0;
            overflow-y: auto;
            transition: all 0.25s ease;
        }

        .admin-right-panel {
            flex-grow: 1;
            height: 100vh;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
        }

        .admin-content-scroll {
            flex-grow: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Hilangkan tampilan scrollbar di modal, konten kanan, dan sidebar */
        .modal,
        .modal-body,
        .admin-content-scroll,
        #adminSidebar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .modal::-webkit-scrollbar,
        .modal-body::-webkit-scrollbar,
        .admin-content-scroll::-webkit-scrollbar,
        #adminSidebar::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        @media (max-width: 991.98px) {
            #adminSidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
                z-index: 1045;
            }
            #adminSidebar.show {
                left: 0;
            }
        }
    </style>
</head>
<body class="bg-light">
    @include('website.components.global-loader')

    <div class="d-flex admin-shell">
        {{-- Sidebar Kiri --}}
        @include('website.layouts.admin.dashboard-layouts.sidebar')

        {{-- Area Kanan --}}
        <div class="admin-right-panel">
            @include('website.layouts.admin.dashboard-layouts.header')

            <main class="admin-content-scroll p-4">
                @yield('content')
            </main>

            <footer class="bg-white border-top border-dark py-3 px-4 flex-shrink-0 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span class="font-oswald text-uppercase small text-muted">
                    &copy; {{ date('Y') }} Zaka Zaky Toys — Admin Control Panel
                </span>
                <span class="font-oswald text-uppercase small text-dark">
                    Developed by Arzu Septa Firdaus
                </span>
            </footer>
        </div>
    </div>

    @stack('modals')

    <script>
        const panelTitles = {
            dashboard: 'Dashboard Overview',
            users: 'Manajemen Data Users',
            events: 'Manajemen Event & Promo',
            products: 'Manajemen Data Product'
        };

        function switchAdminPanel(panelName) {
            document.querySelectorAll('.admin-panel').forEach(panel => {
                panel.classList.add('d-none');
            });

            const targetPanel = document.getElementById('panel-' + panelName);
            if (targetPanel) {
                targetPanel.classList.remove('d-none');
            }

            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                if (btn.dataset.panel === panelName) {
                    btn.classList.remove('text-white-50');
                    btn.classList.add('bg-white', 'text-dark', 'fw-bold');
                } else {
                    btn.classList.remove('bg-white', 'text-dark', 'fw-bold');
                    btn.classList.add('text-white-50');
                }
            });

            const headerTitle = document.getElementById('adminHeaderTitle');
            if (headerTitle && panelTitles[panelName]) {
                headerTitle.textContent = panelTitles[panelName];
            }

            const contentArea = document.querySelector('.admin-content-scroll');
            if (contentArea) {
                contentArea.scrollTop = 0;
            }

            const sidebar = document.getElementById('adminSidebar');
            if (sidebar) {
                sidebar.classList.remove('show');
            }

            sessionStorage.setItem('zz_admin_active_panel', panelName);
        }

        function hideGlobalLoader() {
            const loader = document.getElementById('global-loader');
            if (loader && loader.style.display !== 'none') {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 400);
            }
        }

        window.addEventListener('load', hideGlobalLoader);
        setTimeout(hideGlobalLoader, 1500);

        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const sidebar = document.getElementById('adminSidebar');
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                });
            }

            const savedPanel = sessionStorage.getItem('zz_admin_active_panel');
            if (savedPanel && document.getElementById('panel-' + savedPanel)) {
                switchAdminPanel(savedPanel);
            }
        });
    </script>
</body>
</html>
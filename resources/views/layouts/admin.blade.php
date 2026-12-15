<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Difany Praksul</title>

    <!-- Font Source Sans 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.css') }}">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- Header -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="{{ url('/dashboard') }}" class="nav-link">Home</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle me-1"></i>
                            Admin
                        </span>
                    </li>
                </ul>

            </div>
        </nav>
        <!-- End Header -->


        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

            <div class="sidebar-brand">
                <a href="{{ url('/dashboard') }}" class="brand-link">
                    <img
                        src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}"
                        alt="Logo"
                        class="brand-image opacity-75 shadow"
                    >
                    <span class="brand-text fw-light">Difany Praksul</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul
                        class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        data-accordion="false"
                    >

                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}"
                               class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">MASTER MENU</li>

                        <li class="nav-item">
                            <a href="{{ url('/menu') }}"
                               class="nav-link {{ request()->is('menu*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-list-ul"></i>
                                <p>Menu</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ url('/pages') }}"
                               class="nav-link {{ request()->is('pages*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark"></i>
                                <p>Pages</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>

        </aside>
        <!-- End Sidebar -->


        <!-- Main Content -->
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">@yield('page-title', 'Dashboard')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item">
                                    <a href="{{ url('/dashboard') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    @yield('page-title', 'Dashboard')
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    @yield('content')

                </div>
            </div>

        </main>
        <!-- End Main Content -->


        <!-- Footer -->
        <footer class="app-footer">
            <strong>
                Copyright &copy; {{ date('Y') }} Difany Praksul.
            </strong>
            All rights reserved.
        </footer>
        <!-- End Footer -->

    </div>


    <!-- OverlayScrollbars -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>

    <!-- Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

    <!-- AdminLTE JS -->
    <script src="{{ asset('adminlte/js/adminlte.js') }}"></script>

    <script>
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');

        if (
            sidebarWrapper &&
            window.OverlayScrollbarsGlobal?.OverlayScrollbars
        ) {
            window.OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: 'os-theme-light',
                    autoHide: 'leave',
                    clickScroll: true
                }
            });
        }
    </script>

    @stack('scripts')

</body>
</html>

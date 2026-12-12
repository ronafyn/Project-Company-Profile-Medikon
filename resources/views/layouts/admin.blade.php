<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin MPL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #c0658a;
            --brand-dark: #a24d72;
            --brand-soft: #fbeaf1;
            --page: #fffafc;
            --ink: #3d2a33;
        }

        body {
            background: var(--page);
            color: var(--ink);
            font-family: system-ui, sans-serif;
        }

        .admin-sidebar {
            width: 250px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #f2e3e9;
            box-shadow: 3px 0 15px rgba(160, 77, 114, .04);
        }

        .brand-logo {
            color: var(--brand-dark);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-subtitle {
            color: #987b88;
            font-size: 12px;
        }

        .admin-nav .nav-link {
            color: #715765;
            padding: 11px 14px;
            margin-bottom: 6px;
            border-radius: 10px;
            transition: .2s;
        }

        .admin-nav .nav-link i {
            margin-right: 9px;
        }

        .admin-nav .nav-link:hover,
        .admin-nav .nav-link.active {
            background: var(--brand-soft);
            color: var(--brand-dark);
            font-weight: 600;
        }

        .admin-header {
            background: #fff;
            border-bottom: 1px solid #f2e3e9;
        }

        .admin-content {
            padding: 28px;
        }

        .admin-content .card {
            border: 1px solid #f5e6ec;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(160, 77, 114, .05);
        }

        .btn-admin {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }

        .btn-admin:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }

        .btn-logout {
            color: var(--brand-dark);
            border-color: var(--brand);
        }

        .btn-logout:hover {
            background: var(--brand);
            color: #fff;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 190px;
                flex-shrink: 0;
            }

            .admin-content {
                padding: 16px;
            }
        }

/* ===== TEMA GLOBAL HALAMAN ADMIN MPL ===== */

.admin-content h1,
.admin-content h2,
.admin-content h3,
.admin-content h4,
.admin-content h5 {
    color: #3d2a33;
    font-weight: 700;
}

.admin-content .btn-primary {
    background: #c0658a;
    border-color: #c0658a;
    color: #fff;
}

.admin-content .btn-primary:hover {
    background: #a24d72;
    border-color: #a24d72;
}

.admin-content .btn-secondary {
    background: #fbeaf1;
    border-color: #fbeaf1;
    color: #a24d72;
}

.admin-content .btn-secondary:hover {
    background: #f4d7e3;
    color: #a24d72;
}

.admin-content .form-control,
.admin-content .form-select {
    border-radius: 10px;
    border-color: #ead7e0;
}

.admin-content .form-control:focus,
.admin-content .form-select:focus {
    border-color: #c0658a;
    box-shadow: 0 0 0 .2rem rgba(192, 101, 138, .12);
}

.admin-content .table thead th {
    background: #fbeaf1;
    color: #a24d72;
    border-bottom: 1px solid #f0dce5;
    white-space: nowrap;
}

.admin-content .table td {
    border-color: #f5e8ee;
}

.admin-content .pagination .page-link {
    color: #a24d72;
    border-color: #f0dce5;
}

.admin-content .pagination .active .page-link {
    background: #c0658a;
    border-color: #c0658a;
    color: #fff;
}

.admin-content .alert-success {
    border-color: #d5eadb;
    border-radius: 12px;
}

.admin-content .alert-danger {
    border-radius: 12px;
}

.admin-content .card {
    border-radius: 16px;
}

.admin-content img {
    max-width: 100%;
}

/* ===== RESPONSIVE ADMIN MPL ===== */

.admin-sidebar {
    flex-shrink: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}

.admin-header {
    position: sticky;
    top: 0;
    z-index: 100;
}

.admin-content {
    min-width: 0;
}

.admin-content .table-responsive {
    border-radius: 10px;
}

@media (max-width: 768px) {
    .admin-sidebar {
        width: 165px !important;
        padding: 12px !important;
    }

    .brand-logo {
        font-size: 16px;
    }

    .brand-subtitle {
        font-size: 10px;
    }

    .admin-nav .nav-link {
        font-size: 13px;
        padding: 10px 8px;
    }

    .admin-header {
        padding: 14px !important;
    }

    .admin-header h1 {
        font-size: 16px;
    }

    .admin-header span {
        font-size: 11px !important;
    }

    .admin-content {
        padding: 14px;
    }

    .admin-content h2 {
        font-size: 21px;
    }
}

@media (max-width: 480px) {
    .admin-sidebar {
        width: 125px !important;
        padding: 8px !important;
    }

    .brand-logo {
        font-size: 13px;
    }

    .admin-nav .nav-link {
        font-size: 11px;
        padding: 9px 5px;
    }

    .admin-header {
        padding: 12px !important;
    }

    .admin-content {
        padding: 10px;
    }
}

    </style>
</head>

<body>
<div class="d-flex">

    <aside class="admin-sidebar p-3 d-flex flex-column">
        <a href="{{ route('admin.dashboard') }}" class="brand-logo mb-1">
            <i class="bi bi-heart-pulse-fill"></i> MPL Admin
        </a>
        <div class="brand-subtitle mb-4">Medikon Prima Laboratories</div>

        <nav class="nav flex-column flex-grow-1 admin-nav">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a class="nav-link {{ request()->routeIs('admin.profil*') ? 'active' : '' }}"
               href="{{ route('admin.profil.index') }}">
                <i class="bi bi-building"></i> Profil
            
            <a class="nav-link {{ request()->routeIs('admin.produk*') ? 'active' : '' }}"
               href="{{ route('admin.produk.index') }}">
                <i class="bi bi-capsule"></i> Produk
            </a>

            <a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}"
               href="{{ route('admin.artikel.index') }}">
                <i class="bi bi-newspaper"></i> Artikel
            </a>

            <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}"
               href="{{ route('admin.galeri.index') }}">
                <i class="bi bi-images"></i> Galeri
            </a>

            <a class="nav-link mt-3" href="{{ route('beranda') }}" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Website
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-3">
                @csrf
                <button type="submit" class="btn btn-outline w-100 btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    <div class="flex-grow-1" style="min-width:0;">
        <header class="admin-header px-4 py-3 d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0 fw-bold">@yield('title', 'Dashboard')</h1>

            <span class="text-muted small">
                <i class="bi bi-person-circle text-brand"></i>
                {{ session('admin_name') }}
            </span>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

</div>
</body>
</html>
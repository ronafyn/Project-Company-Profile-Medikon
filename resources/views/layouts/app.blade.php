<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | PT. Medikon Prima Laboratories</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <style>
        :root { --brand:#c0658a; --brand-dark:#a24d72; --brand-soft:#fbeaf1; }
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background:#fffafc; color:#3d2a33; }
        .bg-brand { background-color: var(--brand) !important; }
        .text-brand { color: var(--brand) !important; }
        .card { border-radius: 1rem; }

        .btn-brand { background:var(--brand); color:#fff; border:0; border-radius:50rem; padding:.65rem 1.6rem; font-weight:600; }
        .btn-brand:hover { background:var(--brand-dark); color:#fff; }
        .btn-outline-brand { border:2px solid var(--brand); color:var(--brand); border-radius:50rem; padding:.6rem 1.6rem; font-weight:600; }
        .btn-outline-brand:hover { background:var(--brand); color:#fff; }

        .navbar { background:rgba(255,255,255,.95); backdrop-filter:blur(8px); box-shadow:0 2px 12px rgba(192,101,138,.12); }
        .brand-mark { width:50px; padding:0 .8rem; border-radius:12px; background: var(--brand); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem, letter-spacing:1px; margin-right:.7rem;, flex-shrink:0, white-space:nowrap; }
        .brand-text { display:flex; flex-direction:column; line-height:1.1; }
        .brand-text strong { font-size:1.15rem; color:var(--brand); letter-spacing:.3px; }
        .brand-text small { font-size:.68rem; color:#8a6b79; font-weight:500; letter-spacing:.8px; text-transform:uppercase; }
        .nav-link { color:#5a4550 !important; font-weight:500; border-radius:50rem; padding:.45rem 1rem !important; margin-left:.25rem; }
        .nav-link:hover { background:var(--brand-soft); }
        .nav-link.active { background:var(--brand); color:#fff !important; }

        .hero { background:linear-gradient(135deg,#fbeaf1 0%,#f4d6e2 55%,#e8b9cf 100%); border-radius:1.5rem; padding:4.5rem 1.5rem; }
        .hero-badge { display:inline-block; background:#fff; color:var(--brand); font-weight:600; font-size:.85rem; padding:.35rem 1rem; border-radius:50rem; margin-bottom:1rem; }
        .page-header { background:linear-gradient(135deg,#fbeaf1,#f4d6e2); border-radius:1.25rem; padding:2.5rem 1.5rem; margin-bottom:2rem; }

        .feature-icon { width:56px; height:56px; border-radius:50%; background:#fff; color:var(--brand); font-weight:800; font-size:1.3rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; }
        .soft-card { border:0; background:#fbeaf1; box-shadow:0 4px 16px rgba(192,101,138,.10); transition:.25s; }
        .soft-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(192,101,138,.18); }

        .produk-card { border:0; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,.07); transition:.25s; }
        .produk-card:hover { transform:translateY(-6px); box-shadow:0 12px 28px rgba(192,101,138,.22); }
        .produk-img-wrap { overflow:hidden; }
        .produk-img { height:200px; width:100%; object-fit:cover; transition:transform .4s; }
        .produk-card:hover .produk-img { transform:scale(1.07); }
        .badge-kategori { background:var(--brand-soft); color:var(--brand); font-weight:600; border-radius:50rem; padding:.4rem .8rem; }
        .harga { color:var(--brand); font-weight:800; font-size:1.1rem; }

        .filter-btn { border:1px solid var(--brand); color:var(--brand); background:#fff; border-radius:50rem; padding:.35rem 1.1rem; font-size:.9rem; font-weight:500; }
        .filter-btn:hover, .filter-btn.active { background:var(--brand); color:#fff; }

        footer.site-footer { background:linear-gradient(135deg,#8c3f5f,#c0658a); color:#fff; margin-top:2rem; }
        footer.site-footer a { color:#fde9f1; text-decoration:none; }
        footer.site-footer a:hover { color:#fff; text-decoration:underline; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('beranda') }}">
            <span class="brand-mark"> MPL </span>
            <span class="brand-text">
                <strong>Medikon Prima Laboratories</strong>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('produk*') ? 'active' : '' }}" href="{{ route('produk') }}">Produk</a></li>
                <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('artikel*') ? 'active' : '' }}" href="{{ route('artikel') }}">Artikel</a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
</li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container w-100 py-4 flex-grow-1">
    @yield('content')
</main>
<footer class="site-footer py-4 text-center">
    <div class="container">
        <p class="small mb-1">Made with <span style="color:#ffd1e3">&hearts;</span> by Rona Fitriyani - 251011701083</p>
        <p class="small mb-1 opacity-75">&copy; {{ date('Y') }} PT. Medikon Prima Laboratories. Seluruh hak cipta dilindungi.</p>
        <a href="{{ route('login') }}" class="small opacity-50 text-reset text-decoration-none">Login Admin</a>
    </div>
</footer>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
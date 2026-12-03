<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo de repuestos y accesorios para motocicletas.">
    <title>@yield('titulo', 'Catálogo de repuestos') · Catálogo Motos</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --cm-rojo: #e11d2e;
            --cm-rojo-oscuro: #b3121f;
            --cm-negro: #15171c;
            --cm-gris: #f4f5f7;
            --cm-borde: #e4e6eb;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background-color: var(--cm-gris);
            color: #23262d;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        /* ---------- Barra de navegación ---------- */
        .navbar-cm {
            background: linear-gradient(100deg, #15171c 0%, #262a33 100%);
            box-shadow: 0 6px 24px rgba(15, 17, 21, .18);
        }

        .navbar-cm .navbar-brand {
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--cm-rojo);
            color: #fff;
            font-size: 1.15rem;
            box-shadow: 0 6px 16px rgba(225, 29, 46, .35);
        }

        .avatar-cm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .16);
            font-size: .8rem;
            font-weight: 700;
        }

        .navbar-cm .nav-link {
            color: rgba(255, 255, 255, .72);
            font-weight: 500;
        }

        .navbar-cm .nav-link:hover,
        .navbar-cm .nav-link.active {
            color: #fff;
        }

        /* ---------- Botones ---------- */
        .btn-cm {
            --bs-btn-bg: var(--cm-rojo);
            --bs-btn-border-color: var(--cm-rojo);
            --bs-btn-hover-bg: var(--cm-rojo-oscuro);
            --bs-btn-hover-border-color: var(--cm-rojo-oscuro);
            --bs-btn-active-bg: var(--cm-rojo-oscuro);
            --bs-btn-active-border-color: var(--cm-rojo-oscuro);
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
            --bs-btn-active-color: #fff;
        }

        .btn-cm:focus-visible {
            box-shadow: 0 0 0 .25rem rgba(225, 29, 46, .35);
        }

        /* ---------- Portada ---------- */
        .hero-cm {
            background:
                radial-gradient(circle at 82% 18%, rgba(225, 29, 46, .30), transparent 42%),
                radial-gradient(circle at 12% 88%, rgba(225, 29, 46, .14), transparent 40%),
                linear-gradient(100deg, #15171c 0%, #242830 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            background: rgba(255, 255, 255, .12);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .16);
            font-weight: 600;
        }

        .stat-card {
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 14px;
            padding: .85rem .5rem;
            text-align: center;
            color: #fff;
            height: 100%;
        }

        .stat-card .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: rgba(255, 255, 255, .62);
        }

        /* ---------- Tarjetas ---------- */
        .card-cm {
            border: 1px solid var(--cm-borde);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(20, 22, 28, .04);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .repuesto-item .card-cm:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(20, 22, 28, .10);
        }

        .card-img-wrap {
            position: relative;
            height: 168px;
            border-radius: 16px 16px 0 0;
            overflow: hidden;
            background: #eef0f3;
        }

        .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .placeholder-img {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b9bec7;
            font-size: 2.6rem;
            background: linear-gradient(135deg, #f0f2f5, #e4e7ec);
        }

        .estado-badge {
            position: absolute;
            top: .6rem;
            right: .6rem;
            font-size: .7rem;
            font-weight: 600;
            padding: .35em .7em;
            border-radius: 999px;
            backdrop-filter: blur(4px);
        }

        .cat-badge {
            background: #fdecee;
            color: var(--cm-rojo-oscuro);
            font-weight: 600;
            font-size: .7rem;
            border-radius: 999px;
            padding: .4em .75em;
        }

        .price-cm {
            color: var(--cm-negro);
            font-weight: 800;
            font-size: 1.1rem;
            line-height: 1.1;
        }

        .card-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
        }

        /* ---------- Filtros ---------- */
        .filters-bar {
            background: #fff;
            border: 1px solid var(--cm-borde);
            border-radius: 14px;
            padding: .75rem;
        }

        /* ---------- Formularios ---------- */
        .form-label {
            font-weight: 600;
            font-size: .875rem;
        }

        .input-group-text {
            background: #f6f7f9;
            border-color: #dee2e6;
            color: #6c757d;
        }

        /* ---------- Login ---------- */
        .login-card {
            border-radius: 20px;
        }

        .login-brand {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            font-size: 1.6rem;
        }

        /* ---------- Detalle ---------- */
        .detail-media {
            background: linear-gradient(135deg, #f0f2f5, #e4e7ec);
            min-height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-media img {
            width: 100%;
            height: 100%;
            max-height: 460px;
            object-fit: cover;
        }

        .detail-media .placeholder-img {
            min-height: 280px;
            font-size: 4rem;
        }

        .info-chip {
            background: #f6f7f9;
            border: 1px solid var(--cm-borde);
            border-radius: 12px;
            padding: .8rem 1rem;
            height: 100%;
        }

        .info-chip .info-label {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #8a909a;
            font-weight: 600;
        }

        .info-chip .info-value {
            font-weight: 700;
            color: var(--cm-negro);
        }

        /* ---------- Vacío ---------- */
        .empty-state {
            background: #fff;
            border: 1px dashed #cfd4dc;
            border-radius: 16px;
            padding: 3rem 1.5rem;
            text-align: center;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 2.6rem;
            color: #c2c7cf;
        }

        /* ---------- Pie ---------- */
        .footer-cm {
            background: linear-gradient(100deg, #15171c 0%, #262a33 100%);
            color: rgba(255, 255, 255, .55);
        }
    </style>

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('repuesto.index') }}">
                <span class="brand-icon"><i class="bi bi-gear-wide-connected"></i></span>
                <span>Catálogo <span class="text-danger">Motos</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal"
                    aria-controls="navPrincipal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navPrincipal">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('repuesto.index') ? 'active' : '' }}"
                           href="{{ route('repuesto.index') }}">
                            <i class="bi bi-grid me-1"></i> Catálogo
                        </a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('repuesto.create') ? 'active' : '' }}"
                               href="{{ route('repuesto.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo repuesto
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar-cm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-cm btn-sm px-3 py-2" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('contenido')
        </div>
    </main>

    <footer class="footer-cm mt-auto py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span class="small">© {{ date('Y') }} Catálogo Motos · Repuestos y accesorios</span>
            <span class="small"><i class="bi bi-geo-alt me-1"></i> Honduras</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

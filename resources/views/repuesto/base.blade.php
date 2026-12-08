<!doctype html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo de repuestos y accesorios para motocicletas de DUB Accessories Shop.">
    <title>@yield('titulo', 'Catálogo de repuestos') · DUB Accessories Shop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root,
        [data-bs-theme="dark"] {
            --cm-fondo: #080A0D;
            --cm-panel: #101820;
            --cm-panel-2: #16222C;
            --cm-hueco: #0C1216;
            --cm-linea: #263640;
            --cm-linea-fuerte: #334854;
            --cm-texto: #F2F3F4;
            --cm-suave: #A0A8AF;
            --cm-tenue: #6E7A83;
            --cm-oro: #36B6D0;
            --cm-oro-claro: #5FCBE0;
            --cm-cian: #36B6D0;
            --cm-rojo: #DC3545;

            --bs-body-bg: var(--cm-fondo);
            --bs-body-color: var(--cm-texto);
            --bs-secondary-color: var(--cm-suave);
            --bs-tertiary-bg: var(--cm-panel);
            --bs-border-color: var(--cm-linea);
            --bs-emphasis-color: #fff;
            --bs-link-color: #36B6D0;
            --bs-link-hover-color: #fff;
            --bs-body-font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-border-radius: 8px;
            --bs-border-radius-sm: 4px;
            --bs-border-radius-lg: 10px;
        }

        body {
            font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: 1rem;
            color: var(--cm-texto);
            background-color: var(--cm-fondo);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            letter-spacing: -.01em;
            color: #fff;
        }

        /* Titulares de rótulo: solo para encabezados grandes */
        .display-6,
        .hero-title,
        .page-title,
        .login-title {
            font-family: 'Montserrat', 'Inter', sans-serif;
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.04;
        }

        .hero-title {
            font-size: clamp(2.2rem, 5.2vw, 3.4rem);
            max-width: 20ch;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 2.6rem);
        }

        .login-title {
            font-size: 2.1rem;
        }

        .text-oro { color: var(--cm-oro) !important; }
        .text-cian { color: var(--cm-cian) !important; }
        .text-muted { color: var(--cm-suave) !important; }

        /* ---------- Barra de navegación ---------- */
        .navbar-cm {
            background: var(--cm-fondo);
            border-bottom: 1px solid rgba(54, 182, 208, .25);
        }

        .navbar-cm .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Montserrat', sans-serif;
            color: #fff;
        }

        .navbar-cm .brand-logo {
            height: 56px;
            width: auto;
            flex-shrink: 0;
        }

        .navbar-cm .brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            line-height: 1;
        }

        .navbar-cm .brand-text strong {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: var(--cm-texto);
        }

        .navbar-cm .brand-text small {
            font-size: .62rem;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--cm-oro);
        }

        .avatar-cm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 2px;
            background: var(--cm-panel-2);
            border: 1px solid var(--cm-linea-fuerte);
            color: var(--cm-texto);
            font-size: .7rem;
            font-weight: 600;
        }

        .navbar-cm .nav-link {
            color: var(--cm-suave);
            font-size: .95rem;
            font-weight: 500;
            padding-block: .5rem;
        }

        .navbar-cm .nav-link:hover,
        .navbar-cm .nav-link.active {
            color: var(--cm-oro);
        }

        .navbar-cm .navbar-toggler {
            border-color: var(--cm-linea-fuerte);
        }

        /* ---------- Botones ---------- */
        .btn {
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: .01em;
        }

        .btn-cm {
            --bs-btn-bg: var(--cm-oro);
            --bs-btn-border-color: var(--cm-oro);
            --bs-btn-hover-bg: var(--cm-oro-claro);
            --bs-btn-hover-border-color: var(--cm-oro-claro);
            --bs-btn-active-bg: #2A9EB8;
            --bs-btn-active-border-color: #2A9EB8;
            --bs-btn-color: #080A0D;
            --bs-btn-hover-color: #080A0D;
            --bs-btn-active-color: #080A0D;
            --bs-btn-focus-shadow-rgb: 54, 182, 208;
        }

        .btn-outline-dark {
            --bs-btn-color: var(--cm-texto);
            --bs-btn-border-color: var(--cm-linea-fuerte);
            --bs-btn-hover-bg: rgba(255, 255, 255, .06);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-border-color: rgba(255, 255, 255, .38);
            --bs-btn-active-bg: rgba(255, 255, 255, .12);
            --bs-btn-active-border-color: rgba(255, 255, 255, .46);
            --bs-btn-active-color: #fff;
            --bs-btn-focus-shadow-rgb: 255, 255, 255;
            --bs-btn-disabled-color: var(--cm-tenue);
            --bs-btn-disabled-border-color: var(--cm-linea);
        }

        .btn-outline-secondary {
            --bs-btn-color: var(--cm-suave);
            --bs-btn-border-color: var(--cm-linea-fuerte);
            --bs-btn-hover-bg: rgba(255, 255, 255, .06);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-border-color: rgba(255, 255, 255, .38);
            --bs-btn-active-border-color: rgba(255, 255, 255, .46);
        }

        .btn-outline-danger {
            --bs-btn-color: #e89b94;
            --bs-btn-border-color: rgba(224, 90, 79, .48);
            --bs-btn-hover-bg: rgba(224, 90, 79, .14);
            --bs-btn-hover-color: #ffd7d3;
            --bs-btn-hover-border-color: rgba(224, 90, 79, .68);
        }

        /* ---------- Portada ---------- */
        .hero-cm {
            padding: 2.5rem 0 2rem;
            border-bottom: 1px solid var(--cm-linea);
            margin-bottom: 1.75rem;
        }

        .hero-rule {
            display: block;
            width: 46px;
            height: 2px;
            background: var(--cm-oro);
            margin-bottom: 1.15rem;
        }

        .hero-lead {
            color: var(--cm-suave);
            max-width: 56ch;
            font-size: 1.05rem;
        }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            margin-top: 1.75rem;
        }

        .stat-inline {
            padding-right: 1.75rem;
        }

        .stat-inline + .stat-inline {
            padding-left: 1.75rem;
            border-left: 1px solid var(--cm-linea);
        }

        .stat-inline .num {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            line-height: .95;
            color: var(--cm-oro);
        }

        .stat-inline .num-cian { color: var(--cm-cian); }
        .stat-inline .num-blanco { color: var(--cm-texto); }

        .stat-inline .lbl {
            display: block;
            margin-top: .15rem;
            font-size: .74rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--cm-tenue);
        }

        /* ---------- Tarjetas ---------- */
        .card-cm {
            border: 1px solid var(--cm-linea);
            border-radius: 8px;
            background: var(--cm-panel);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .35);
            transition: border-color .2s ease, transform .2s ease;
        }

        .repuesto-item .card-cm:hover {
            border-color: rgba(54, 182, 208, .55);
            transform: translateY(-2px);
        }

        .card-img-wrap {
            position: relative;
            height: 172px;
            border-radius: 0;
            overflow: hidden;
            background: var(--cm-hueco);
            border-bottom: 1px solid var(--cm-linea);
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
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            color: #3a3a3a;
            font-size: 2.2rem;
            background:
                repeating-linear-gradient(45deg, rgba(255, 255, 255, .014) 0 2px, transparent 2px 9px),
                var(--cm-hueco);
        }

        .placeholder-img span {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: #454545;
        }

        /* Etiqueta de estado sobria: sin píldora, con barra lateral */
        .estado-badge {
            position: absolute;
            top: 0;
            left: 0;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            padding: .3em .55em;
            border-radius: 0;
            background: rgba(8, 8, 8, .82);
            color: #fff;
        }

        .estado-disp {
            border-left: 2px solid var(--cm-cian);
        }

        .estado-agotado {
            border-left: 2px solid var(--cm-rojo);
        }

        .estado-linea {
            position: static;
            display: inline-block;
            background: transparent;
            padding: 0;
            color: var(--cm-suave);
        }

        .estado-linea.estado-disp { color: #8fd6e2; }
        .estado-linea.estado-agotado { color: #e89b94; }

        .cat-badge {
            background: transparent;
            border: 0;
            color: var(--cm-suave);
            font-size: .75rem;
            font-weight: 500;
            letter-spacing: .02em;
            border-radius: 0;
            padding: 0;
            text-transform: none;
        }

        .code-cm {
            font-family: 'IBM Plex Mono', monospace;
            font-size: .72rem;
            color: var(--cm-tenue);
        }

        .badge-neutro {
            background: transparent;
            border: 1px solid var(--cm-linea-fuerte);
            color: var(--cm-suave);
            font-size: .72rem;
            font-weight: 500;
            border-radius: 2px;
            padding: .25em .55em;
        }

        .card-title-cm {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.02rem;
            font-weight: 700;
            line-height: 1.3;
            color: #fff;
        }

        .price-cm {
            font-family: 'Montserrat', sans-serif;
            color: var(--cm-oro);
            font-weight: 800;
            font-size: 1.15rem;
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
            background: var(--cm-panel);
            border: 1px solid var(--cm-linea);
            border-radius: 3px;
            padding: .75rem;
        }

        /* ---------- Formularios ---------- */
        .form-label {
            font-weight: 500;
            font-size: .85rem;
            color: var(--cm-suave);
            margin-bottom: .35rem;
        }

        .form-control,
        .form-select {
            background-color: var(--cm-hueco);
            border-color: var(--cm-linea-fuerte);
            color: var(--cm-texto);
            border-radius: 2px;
        }

        .form-control::placeholder {
            color: var(--cm-tenue);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--cm-hueco);
            border-color: var(--cm-oro);
            color: #fff;
            box-shadow: 0 0 0 .16rem rgba(54, 182, 208, .18);
        }

        .form-select option {
            background: var(--cm-panel);
            color: var(--cm-texto);
        }

        .input-group-text {
            background: var(--cm-panel-2);
            border-color: var(--cm-linea-fuerte);
            color: var(--cm-tenue);
        }

        .form-check-input {
            background-color: var(--cm-hueco);
            border-color: var(--cm-linea-fuerte);
        }

        .form-check-input:checked {
            background-color: var(--cm-oro);
            border-color: var(--cm-oro);
        }

        .form-check-input:focus {
            border-color: var(--cm-oro);
            box-shadow: 0 0 0 .16rem rgba(54, 182, 208, .2);
        }

        .form-check-label {
            color: var(--cm-suave);
        }

        .invalid-feedback {
            color: #e89b94;
        }

        .is-invalid {
            border-color: rgba(224, 90, 79, .62) !important;
        }

        .is-invalid:focus {
            border-color: rgba(224, 90, 79, .84) !important;
            box-shadow: 0 0 0 .16rem rgba(224, 90, 79, .16) !important;
        }

        /* ---------- Alertas ---------- */
        .alert {
            border-radius: 3px;
            border: 1px solid var(--cm-linea);
        }

        .alert-success {
            background: rgba(67, 189, 214, .08);
            border-color: rgba(67, 189, 214, .3);
            color: #a3dce8;
        }

        .alert-danger {
            background: rgba(224, 90, 79, .08);
            border-color: rgba(224, 90, 79, .33);
            color: #eeaaa4;
        }

        .alert-warning {
            background: rgba(54, 182, 208, .08);
            border-color: rgba(54, 182, 208, .33);
            color: #e6c994;
        }

        .alert .btn-close {
            filter: invert(1) grayscale(1) brightness(1.6);
            opacity: .5;
        }

        /* ---------- Menú desplegable ---------- */
        .dropdown-menu {
            background: var(--cm-panel);
            border: 1px solid var(--cm-linea);
            border-radius: 3px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .5);
        }

        .dropdown-item {
            color: var(--cm-texto);
            font-size: .92rem;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background: rgba(54, 182, 208, .1);
            color: #fff;
        }

        .dropdown-divider {
            border-color: var(--cm-linea);
        }

        .dropdown-item-text.text-muted {
            color: var(--cm-tenue) !important;
        }

        /* ---------- Login ---------- */
        .login-card {
            border-radius: 3px;
        }

        /* ---------- Detalle ---------- */
        .detail-media {
            background: var(--cm-hueco);
            border-right: 1px solid var(--cm-linea);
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
            font-size: 3rem;
        }

        .info-chip {
            background: var(--cm-hueco);
            border: 1px solid var(--cm-linea);
            border-radius: 2px;
            padding: .7rem .85rem;
            height: 100%;
        }

        .info-chip .info-label {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--cm-tenue);
            font-weight: 500;
        }

        .info-chip .info-value {
            font-weight: 600;
            color: var(--cm-texto);
        }

        /* ---------- Tablas ---------- */
        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--cm-texto);
            --bs-table-border-color: var(--cm-linea);
            --bs-table-hover-bg: rgba(54, 182, 208, .05);
            --bs-table-hover-color: #fff;
        }

        .table thead th {
            font-size: .72rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--cm-tenue);
            border-bottom-color: var(--cm-linea-fuerte);
        }

        /* ---------- Vacío ---------- */
        .empty-state {
            background: var(--cm-panel);
            border: 1px dashed var(--cm-linea-fuerte);
            border-radius: 3px;
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--cm-suave);
        }

        .empty-state i {
            font-size: 2.2rem;
            color: #3a3a3a;
        }

        /* ---------- Confirmar borrado ---------- */
        .confirm-card {
            border-top: 2px solid var(--cm-rojo) !important;
        }

        .confirm-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 2px;
            background: rgba(224, 90, 79, .1);
            border: 1px solid rgba(224, 90, 79, .38);
            color: #e89b94;
            font-size: 1.5rem;
        }

        /* ---------- Pie ---------- */
        .footer-cm {
            background: var(--cm-fondo);
            border-top: 2px solid var(--cm-oro);
            color: var(--cm-suave);
        }

        .footer-brand {
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: .02em;
            color: var(--cm-texto);
        }

        .footer-brand small {
            font-size: .62rem;
            font-weight: 500;
            letter-spacing: .18em;
            color: var(--cm-oro);
        }

        ::selection {
            background: rgba(54, 182, 208, .35);
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .navbar-cm .brand-logo {
                height: 46px;
            }

            .navbar-cm .brand-text {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .stat-inline {
                padding-right: 1.25rem;
            }

            .stat-inline + .stat-inline {
                padding-left: 1.25rem;
            }
        }

        @media (max-width: 767.98px) {
            .detail-media {
                border-right: 0;
                border-bottom: 1px solid var(--cm-linea);
            }

            .hero-stats {
                gap: 1.25rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('repuesto.index') }}">
                <img class="brand-logo" src="{{ asset('img/logo/dub-logo.png') }}" alt="DUB Accessories Shop">
                <span class="brand-text">
                    <strong>DUB</strong>
                    <small>Accessories Shop</small>
                </span>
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
                            Catálogo
                        </a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('repuesto.create') ? 'active' : '' }}"
                               href="{{ route('repuesto.create') }}">
                                Nuevo repuesto
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar-cm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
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
                                Iniciar sesión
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
            <span class="footer-brand">DUB <small>ACCESSORIES SHOP</small></span>
            <span class="small">© {{ date('Y') }} DUB Accessories Shop · Repuestos y accesorios · Honduras</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

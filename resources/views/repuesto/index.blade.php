@extends('repuesto.base')

@section('titulo', 'Catálogo de repuestos')

@section('contenido')
    @php
        $total = $repuestos->count();
        $disponibles = $repuestos->where('disponible', true)->count();
        $categorias = $repuestos->pluck('categoria.nombre')->filter()->unique()->sort()->values();
    @endphp

    <section class="hero-cm">
        <span class="hero-rule"></span>
        <h1 class="hero-title text-white mb-3">Repuestos y accesorios para tu moto</h1>
        <p class="hero-lead mb-0">
            Piezas, protectores y accesorios por categoría y moto compatible.
            Precio y disponibilidad a la vista.
        </p>

        <div class="hero-stats">
            <div class="stat-inline">
                <span class="num">{{ $total }}</span>
                <span class="lbl">Repuestos</span>
            </div>
            <div class="stat-inline">
                <span class="num num-cian">{{ $disponibles }}</span>
                <span class="lbl">Disponibles</span>
            </div>
            <div class="stat-inline">
                <span class="num num-blanco">{{ $categorias->count() }}</span>
                <span class="lbl">Categorías</span>
            </div>
        </div>
    </section>

    <div class="filters-bar mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="buscador" class="form-control" placeholder="Buscar repuesto por nombre..."
                           autocomplete="off" aria-label="Buscar repuesto">
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tags"></i></span>
                    <select id="filtroCategoria" class="form-select" aria-label="Filtrar por categoría">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ \Illuminate\Support\Str::lower($categoria) }}">{{ $categoria }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-motorcycle"></i></span>
                    <select id="filtroMoto" class="form-select" aria-label="Filtrar por moto">
                        <option value="">Todas las motos</option>
                        @foreach ($motosCompatibles as $moto)
                            <option value="{{ \Illuminate\Support\Str::lower($moto) }}">{{ $moto }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-lg-2 d-grid">
                @auth
                    <a href="{{ route('repuesto.create') }}" class="btn btn-cm">
                        <i class="bi bi-plus-lg me-1"></i> Nuevo
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">
                        <i class="bi bi-shield-lock me-1"></i> Administrar
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">
            Mostrando <span id="contadorResultados" class="fw-bold text-oro">{{ $total }}</span>
            de {{ $total }} repuestos
        </p>
        @guest
            <span class="badge badge-neutro">
                <i class="bi bi-eye me-1"></i> Vista pública
            </span>
        @endguest
    </div>

    <div class="row g-3 g-lg-4" id="listaRepuestos">
        @forelse ($repuestos as $repuesto)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 repuesto-item"
                 data-nombre="{{ \Illuminate\Support\Str::lower($repuesto->nombre) }}"
                 data-categoria="{{ \Illuminate\Support\Str::lower($repuesto->categoria->nombre ?? '') }}"
                 data-motos="{{ $repuesto->marcas->map(fn ($marca) => \Illuminate\Support\Str::lower($marca->nombre))->implode('|') }}">
                <article class="card card-cm h-100">
                    <div class="card-img-wrap">
                        @if ($repuesto->imagen)
                            <img src="{{ $repuesto->imagen }}" alt="{{ $repuesto->nombre }}" loading="lazy">
                        @else
                            @php
                                $catClave = \Illuminate\Support\Str::lower($repuesto->categoria->nombre ?? '');
                                $iconoCat = match (true) {
                                    str_contains($catClave, 'freno') => 'bi-disc',
                                    str_contains($catClave, 'motor') => 'bi-gear-wide-connected',
                                    str_contains($catClave, 'eléctric'), str_contains($catClave, 'electric') => 'bi-lightning-charge',
                                    str_contains($catClave, 'suspens') => 'bi-arrows-expand',
                                    str_contains($catClave, 'transmis') => 'bi-link-45deg',
                                    str_contains($catClave, 'protecc') => 'bi-shield-check',
                                    str_contains($catClave, 'slider'), str_contains($catClave, 'defensa') => 'bi-shield',
                                    str_contains($catClave, 'estétic'), str_contains($catClave, 'estetic') => 'bi-brush',
                                    default => 'bi-box-seam',
                                };
                            @endphp
                            <div class="placeholder-img">
                                <i class="bi {{ $iconoCat }}"></i>
                                <span>Sin foto</span>
                            </div>
                        @endif

                        @if ($repuesto->disponible)
                            <span class="estado-badge estado-disp"><i class="bi bi-check-circle me-1"></i>Disponible</span>
                        @else
                            <span class="estado-badge estado-agotado"><i class="bi bi-x-circle me-1"></i>Agotado</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="cat-badge">{{ $repuesto->categoria->nombre ?? 'Sin categoría' }}</span>
                            <span class="code-cm">#{{ str_pad((string) $repuesto->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h2 class="card-title-cm mt-1 mb-1">{{ $repuesto->nombre }}</h2>
                        <p class="text-muted small card-desc mb-2">
                            {{ $repuesto->descripcion ?: 'Sin descripción registrada.' }}
                        </p>

                        @if ($repuesto->marcas->isNotEmpty())
                            <p class="small text-muted mb-2 text-truncate" title="{{ $repuesto->marcas->pluck('nombre')->implode(', ') }}">
                                <i class="bi bi-motorcycle me-1"></i>{{ $repuesto->marcas->pluck('nombre')->implode(', ') }}
                            </p>
                        @endif

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-end mb-3">
                                <div class="price-cm">
                                    @if ($repuesto->precio !== null)
                                        L {{ number_format((float) $repuesto->precio, 2) }}
                                    @else
                                        <span class="text-muted fs-6 fw-normal">Precio pendiente</span>
                                    @endif
                                </div>
                                <span class="small text-muted">
                                    <i class="bi bi-box-seam me-1"></i>Stock: {{ $repuesto->cantidad ?? '—' }}
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('repuesto.show', $repuesto->id) }}" class="btn btn-sm btn-outline-dark flex-grow-1">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </a>
                                @auth
                                    <a href="{{ route('repuesto.edit', $repuesto->id) }}" class="btn btn-sm btn-outline-secondary"
                                       title="Editar" aria-label="Editar {{ $repuesto->nombre }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('repuesto.eliminar', $repuesto->id) }}" class="btn btn-sm btn-outline-danger"
                                       title="Eliminar" aria-label="Eliminar {{ $repuesto->nombre }}">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inbox d-block mb-2"></i>
                    <p class="mb-1 fw-semibold">Todavía no hay repuestos registrados</p>
                    <p class="small mb-0">Cuando se agregue el primer repuesto aparecerá aquí.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="sinResultados" class="empty-state d-none mt-3">
        <i class="bi bi-search d-block mb-2"></i>
        <p class="mb-1 fw-semibold">No encontramos repuestos con esos filtros</p>
        <p class="small mb-0">Prueba con otro nombre o selecciona otra categoría.</p>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const buscador = document.getElementById('buscador');
            const filtro = document.getElementById('filtroCategoria');
            const filtroMoto = document.getElementById('filtroMoto');
            const contador = document.getElementById('contadorResultados');
            const vacio = document.getElementById('sinResultados');
            const items = Array.from(document.querySelectorAll('.repuesto-item'));

            if (!buscador || !filtro) {
                return;
            }

            function aplicarFiltros() {
                const texto = buscador.value.trim().toLowerCase();
                const categoria = filtro.value;
                const moto = filtroMoto ? filtroMoto.value : '';
                let visibles = 0;

                items.forEach(function (item) {
                    const coincideTexto = item.dataset.nombre.includes(texto);
                    const coincideCategoria = !categoria || item.dataset.categoria === categoria;
                    const motos = (item.dataset.motos || '').split('|');
                    const coincideMoto = !moto || motos.includes(moto);
                    const visible = coincideTexto && coincideCategoria && coincideMoto;

                    item.classList.toggle('d-none', !visible);

                    if (visible) {
                        visibles++;
                    }
                });

                if (contador) {
                    contador.textContent = visibles;
                }

                if (vacio) {
                    vacio.classList.toggle('d-none', visibles !== 0 || items.length === 0);
                }
            }

            buscador.addEventListener('input', aplicarFiltros);
            filtro.addEventListener('change', aplicarFiltros);
            if (filtroMoto) {
                filtroMoto.addEventListener('change', aplicarFiltros);
            }
            aplicarFiltros();
        })();
    </script>
@endpush

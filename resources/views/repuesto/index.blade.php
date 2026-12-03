@extends('repuesto.base')

@section('titulo', 'Catálogo de repuestos')

@section('contenido')
    @php
        $total = $repuestos->count();
        $disponibles = $repuestos->where('disponible', true)->count();
        $categorias = $repuestos->pluck('categoria.nombre')->filter()->unique()->sort()->values();
    @endphp

    <section class="hero-cm rounded-4 p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge hero-badge mb-3">
                    <i class="bi bi-lightning-charge-fill me-1"></i> Catálogo en línea
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Repuestos y accesorios para tu moto</h1>
                <p class="text-white-50 mb-0">
                    Encuentra piezas, protectores y accesorios por categoría y moto compatible.
                    Consulta precio y disponibilidad al instante.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="row g-2">
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ $total }}</div>
                            <div class="stat-label">Repuestos</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ $disponibles }}</div>
                            <div class="stat-label">Disponibles</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ $categorias->count() }}</div>
                            <div class="stat-label">Categorías</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="filters-bar mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="buscador" class="form-control" placeholder="Buscar repuesto por nombre..."
                           autocomplete="off" aria-label="Buscar repuesto">
                </div>
            </div>
            <div class="col-12 col-lg-4">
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
            Mostrando <span id="contadorResultados" class="fw-bold text-dark">{{ $total }}</span>
            de {{ $total }} repuestos
        </p>
        @guest
            <span class="badge bg-light text-dark border">
                <i class="bi bi-eye me-1"></i> Vista pública
            </span>
        @endguest
    </div>

    <div class="row g-3 g-lg-4" id="listaRepuestos">
        @forelse ($repuestos as $repuesto)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 repuesto-item"
                 data-nombre="{{ \Illuminate\Support\Str::lower($repuesto->nombre) }}"
                 data-categoria="{{ \Illuminate\Support\Str::lower($repuesto->categoria->nombre ?? '') }}">
                <article class="card card-cm h-100">
                    <div class="card-img-wrap">
                        @if ($repuesto->foto)
                            <img src="{{ $repuesto->foto }}" alt="{{ $repuesto->nombre }}" loading="lazy">
                        @else
                            <div class="placeholder-img"><i class="bi bi-gear"></i></div>
                        @endif

                        @if ($repuesto->disponible)
                            <span class="badge bg-success estado-badge"><i class="bi bi-check-circle me-1"></i>Disponible</span>
                        @else
                            <span class="badge bg-danger estado-badge"><i class="bi bi-x-circle me-1"></i>Agotado</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="cat-badge">{{ $repuesto->categoria->nombre ?? 'Sin categoría' }}</span>
                            <span class="text-muted small">#{{ str_pad((string) $repuesto->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h2 class="h6 fw-bold mt-1 mb-1">{{ $repuesto->nombre }}</h2>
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
            const contador = document.getElementById('contadorResultados');
            const vacio = document.getElementById('sinResultados');
            const items = Array.from(document.querySelectorAll('.repuesto-item'));

            if (!buscador || !filtro) {
                return;
            }

            function aplicarFiltros() {
                const texto = buscador.value.trim().toLowerCase();
                const categoria = filtro.value;
                let visibles = 0;

                items.forEach(function (item) {
                    const coincideTexto = item.dataset.nombre.includes(texto);
                    const coincideCategoria = !categoria || item.dataset.categoria === categoria;
                    const visible = coincideTexto && coincideCategoria;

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
            aplicarFiltros();
        })();
    </script>
@endpush

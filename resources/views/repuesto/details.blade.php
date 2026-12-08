@extends('repuesto.base')

@section('titulo', 'Detalle del repuesto')

@section('contenido')
    <div class="mb-4">
        <a href="{{ route('repuesto.index') }}" class="small text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
        </a>
    </div>

    <div class="card card-cm overflow-hidden mb-4">
        <div class="row g-0">
            <div class="col-md-5 detail-media">
                @if ($repuesto->imagen)
                    <img src="{{ $repuesto->imagen }}" alt="{{ $repuesto->nombre }}">
                @else
                    <div class="placeholder-img">
                        <i class="bi bi-gear"></i>
                        <span>Sin foto</span>
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="cat-badge">{{ $repuesto->categoria->nombre ?? 'Sin categoría' }}</span>
                        @if ($repuesto->disponible)
                            <span class="estado-badge estado-linea estado-disp"><i class="bi bi-check-circle me-1"></i>Disponible</span>
                        @else
                            <span class="estado-badge estado-linea estado-agotado"><i class="bi bi-x-circle me-1"></i>Agotado</span>
                        @endif
                        <span class="text-muted small ms-auto">Código #{{ str_pad((string) $repuesto->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <h1 class="h3 fw-bold mb-2">{{ $repuesto->nombre }}</h1>
                    <p class="text-muted">{{ $repuesto->descripcion ?: 'Sin descripción registrada.' }}</p>

                    <div class="row g-2 mb-4">
                        <div class="col-6 col-lg-4">
                            <div class="info-chip">
                                <div class="info-label">Precio de venta</div>
                                <div class="info-value">
                                    @if ($repuesto->precio !== null)
                                        L {{ number_format((float) $repuesto->precio, 2) }}
                                    @else
                                        Pendiente
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-4">
                            <div class="info-chip">
                                <div class="info-label">Cantidad</div>
                                <div class="info-value">{{ $repuesto->cantidad ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="info-chip">
                                <div class="info-label">Categoría</div>
                                <div class="info-value">{{ $repuesto->categoria->nombre ?? '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        @auth
                            <a href="{{ route('repuesto.edit', $repuesto->id) }}" class="btn btn-cm px-4">
                                <i class="bi bi-pencil me-1"></i> Editar repuesto
                            </a>
                            <a href="{{ route('repuesto.eliminar', $repuesto->id) }}" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-cm px-4">
                                <i class="bi bi-shield-lock me-1"></i> Iniciar sesión para editar
                            </a>
                        @endauth
                        <a href="{{ route('repuesto.index') }}" class="btn btn-outline-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-cm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-motorcycle me-2 text-oro"></i>Motos compatibles</h2>

            @if ($repuesto->marcas->isEmpty())
                <p class="text-muted mb-0">Este repuesto no tiene motos asignadas.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Marca / modelo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($repuesto->marcas as $marca)
                                <tr>
                                    <td class="text-muted">#{{ str_pad((string) $marca->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td class="fw-semibold">{{ $marca->nombre }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

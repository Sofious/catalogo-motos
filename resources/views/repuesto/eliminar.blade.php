@extends('repuesto.base')

@section('titulo', 'Eliminar repuesto')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card card-cm border-0 border-top border-danger border-4">
                <div class="card-body p-4 p-md-5 text-center">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3"
                          style="width: 64px; height: 64px; font-size: 1.7rem;">
                        <i class="bi bi-trash"></i>
                    </span>

                    <h1 class="h4 fw-bold mb-2">Eliminar repuesto</h1>
                    <p class="text-muted mb-1">¿Seguro que quieres eliminar este repuesto?</p>
                    <p class="fw-bold fs-5 mb-1">{{ $repuesto->nombre }}</p>
                    <p class="text-muted small mb-4">
                        Categoría: {{ $repuesto->categoria->nombre ?? 'Sin categoría' }} · Código
                        #{{ str_pad((string) $repuesto->id, 3, '0', STR_PAD_LEFT) }}
                    </p>

                    <p class="alert alert-warning small text-start">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Esta acción no se puede deshacer. El repuesto se quitará del catálogo.
                    </p>

                    <form action="{{ route('repuesto.destroy', $repuesto->id) }}" method="POST"
                          class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-trash me-1"></i> Sí, eliminar
                        </button>
                        <a href="{{ route('repuesto.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

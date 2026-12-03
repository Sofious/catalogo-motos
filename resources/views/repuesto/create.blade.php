@extends('repuesto.base')

@section('titulo', 'Nuevo repuesto')

@section('contenido')
    <div class="mb-4">
        <a href="{{ route('repuesto.index') }}" class="small text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
        </a>
        <div class="mt-3">
            <h1 class="page-title mb-1">Nuevo repuesto</h1>
            <p class="text-muted mb-0">Completa la información para agregar un repuesto al catálogo.</p>
        </div>
    </div>

    <div class="card card-cm">
        <div class="card-body p-4 p-md-5">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Revisa los datos:</p>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('repuesto.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nombre"
                               name="nombre"
                               value="{{ old('nombre') }}"
                               class="form-control @error('nombre') is-invalid @enderror"
                               placeholder="Ej. Pastillas de freno delanteras"
                               maxlength="150"
                               required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion"
                                  name="descripcion"
                                  rows="3"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  placeholder="Detalles del repuesto, material, uso recomendado...">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="precio" class="form-label">Precio de venta</label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number"
                                   id="precio"
                                   name="precio"
                                   value="{{ old('precio') }}"
                                   class="form-control @error('precio') is-invalid @enderror"
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00">
                        </div>
                        @error('precio')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="precio_compra" class="form-label">Precio de compra</label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number"
                                   id="precio_compra"
                                   name="precio_compra"
                                   value="{{ old('precio_compra') }}"
                                   class="form-control @error('precio_compra') is-invalid @enderror"
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00">
                        </div>
                        @error('precio_compra')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="cantidad" class="form-label">Cantidad en inventario</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                            <input type="number"
                                   id="cantidad"
                                   name="cantidad"
                                   value="{{ old('cantidad') }}"
                                   class="form-control @error('cantidad') is-invalid @enderror"
                                   step="1"
                                   min="0"
                                   placeholder="0">
                        </div>
                        @error('cantidad')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="foto" class="form-label">Foto (URL o ruta)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-image"></i></span>
                            <input type="text"
                                   id="foto"
                                   name="foto"
                                   value="{{ old('foto') }}"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   placeholder="https://... o images/repuesto.jpg"
                                   maxlength="255">
                        </div>
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select id="categoria_id"
                                name="categoria_id"
                                class="form-select @error('categoria_id') is-invalid @enderror"
                                required>
                            <option value="">Seleccione una categoría</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-cm px-4">
                        <i class="bi bi-check-lg me-1"></i> Guardar repuesto
                    </button>
                    <a href="{{ route('repuesto.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection

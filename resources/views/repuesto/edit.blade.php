@extends('repuesto.base')

@section('contenido')
    <h1>Editar repuesto</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('repuesto.update', $repuesto->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $repuesto->nombre) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $repuesto->descripcion) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio de venta (L)</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="{{ old('precio', $repuesto->precio) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Precio de compra (L)</label>
            <input type="number" step="0.01" min="0" name="precio_compra" class="form-control" value="{{ old('precio_compra', $repuesto->precio_compra) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" step="1" min="0" name="cantidad" class="form-control" value="{{ old('cantidad', $repuesto->cantidad) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select name="categoria_id" class="form-select">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $repuesto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('repuesto.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection

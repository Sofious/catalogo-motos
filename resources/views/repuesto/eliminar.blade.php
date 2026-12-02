@extends('repuesto.base')

@section('contenido')
    <h1>Eliminar repuesto</h1>

    <p>¿Seguro que quieres eliminar <strong>{{ $repuesto->nombre }}</strong>?</p>
    <p class="text-muted">Categoría: {{ $repuesto->categoria->nombre }}</p>

    <form action="{{ route('repuesto.destroy', $repuesto->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Sí, eliminar</button>
        <a href="{{ route('repuesto.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

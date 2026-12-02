@extends('repuesto.base')

@section('contenido')
    <h1>Detalle del repuesto</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Codigo:</strong> {{ $repuesto->id }}</li>
        <li class="list-group-item"><strong>Nombre:</strong> {{ $repuesto->nombre }}</li>
        <li class="list-group-item"><strong>Descripción:</strong> {{ $repuesto->descripcion ?? 'Sin descripción' }}</li>
        <li class="list-group-item"><strong>Precio de venta:</strong> L {{ $repuesto->precio !== null ? number_format($repuesto->precio, 2) : 'Pendiente' }}</li>
        <li class="list-group-item"><strong>Cantidad:</strong> {{ $repuesto->cantidad ?? 'Pendiente' }}</li>
        <li class="list-group-item"><strong>Categoría:</strong> {{ $repuesto->categoria->nombre }}</li>
        <li class="list-group-item">
            <strong>Disponibilidad:</strong>
            @if ($repuesto->disponible)
                <span class="badge bg-success">Disponible</span>
            @else
                <span class="badge bg-danger">Agotado</span>
            @endif
        </li>
        <li class="list-group-item">
            <strong>Foto:</strong>
            @if ($repuesto->foto)
                <img src="{{ $repuesto->foto }}" alt="{{ $repuesto->nombre }}" style="max-height: 120px;">
            @else
                Sin foto
            @endif
        </li>
    </ul>

    <h3>Motos compatibles</h3>

    @if ($repuesto->marcas->isEmpty())
        <p class="text-muted">Este repuesto no tiene motos asignadas.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Marca / modelo</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($repuesto->marcas as $marca)
                    <tr>
                        <td>{{ $marca->id }}</td>
                        <td>{{ $marca->nombre }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('repuesto.index') }}" class="btn btn-secondary">Volver</a>
@endsection

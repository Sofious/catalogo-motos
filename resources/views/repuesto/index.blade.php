@extends('repuesto.base')

@section('contenido')
    <h1>Lista de repuestos</h1>
    <a href="{{ route('repuesto.create') }}">Crear Repuesto</a>

    <table class="table table-striped table-hover mt-3">
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Repuesto</th>
                <th>Categoría</th>
                <th>Precio de venta</th>
                <th>Cantidad</th>
                <th>Disponibilidad</th>
                <th>Motos compatibles</th>
                <th>Editar</th>
                <th>Eliminar</th>
                <th>Ver</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($repuestos as $repuesto)
                <tr>
                    <td>{{ $repuesto->id }}</td>
                    <td>{{ $repuesto->nombre }}</td>
                    <td>{{ $repuesto->categoria->nombre }}</td>
                    <td>L {{ $repuesto->precio !== null ? number_format($repuesto->precio, 2) : 'Pendiente' }}</td>
                    <td>{{ $repuesto->cantidad ?? 'Pendiente' }}</td>
                    <td>
                        @if ($repuesto->disponible)
                            <span class="badge bg-success">Disponible</span>
                        @else
                            <span class="badge bg-danger">Agotado</span>
                        @endif
                    </td>
                    <td>
                        @forelse ($repuesto->marcas as $marca)
                            <span class="badge bg-secondary">{{ $marca->nombre }}</span>
                        @empty
                            <span class="text-muted">Sin vincular</span>
                        @endforelse
                    </td>
                    <td><a href="{{ route('repuesto.edit', $repuesto->id) }}">Editar</a></td>
                    <td><a href="{{ route('repuesto.eliminar', $repuesto->id) }}">Eliminar</a></td>
                    <td><a href="{{ route('repuesto.show', $repuesto->id) }}">Ver</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

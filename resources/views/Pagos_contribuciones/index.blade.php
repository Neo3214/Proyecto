@extends('Pagos_contribuciones.layout')

@section('content')
<div class="container mt-4">
    <h2>Listado de Pagos de Contribuciones</h2>
    <a href="{{ route('pagos_contribuciones.create') }}" class="btn btn-success mb-3">Nuevo Pago</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Clave Catastral</th>
                <th>Concepto</th>
                <th>Monto</th>
                <th>Fecha de Pago</th>
                <th>Método de Pago</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagos as $pago)
            <tr>
                <td>{{ $pago->id_pago }}</td>
                <td>{{ $pago->clave_catastral }}</td>
                <td>{{ $pago->concepto }}</td>
                <td>{{ $pago->monto }}</td>
                <td>{{ $pago->fecha_pago }}</td>
                <td>{{ $pago->metodo_pago }}</td>
                <td>{{ $pago->estatus }}</td>
                <td>
                    <a href="{{ route('pagos_contribuciones.show', $pago->id_pago) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('pagos_contribuciones.edit', $pago->id_pago) }}" class="btn btn-primary btn-sm">Editar</a>
                    <form action="{{ route('pagos_contribuciones.destroy', $pago->id_pago) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este pago?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

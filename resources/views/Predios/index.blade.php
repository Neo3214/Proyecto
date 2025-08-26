@extends('predios.layout')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Catastro de Predios</h2>
            <a class="btn btn-success" href="{{ route('predios.create') }}">Crear Nuevo Predio</a>
        </div>
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p>{{ $message }}</p>
    </div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No.</th>
            <th>Clave Catastral</th>
            <th>Propietario</th>
            <th>Dirección</th>
            <th>Superficie</th>
            <th width="280px">Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($predios as $predio)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $predio->clave_catastral }}</td>
            <td>{{ $predio->propietario }}</td>
            <td>{{ $predio->direccion }}</td>
            <td>{{ $predio->superficie }}</td>
            <td>
                <form action="{{ route('predios.destroy', $predio->id) }}" method="POST">
                    <a class="btn btn-info btn-sm" href="{{ route('predios.show', $predio->id) }}">Ver</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('predios.edit', $predio->id) }}">Editar</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{!! $predios->links('pagination::bootstrap-5') !!}

@endsection
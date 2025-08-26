@extends('Pagos_contribuciones.layout')

@section('content')
<div class="container mt-4">
    <h2>Detalle del Pago de Contribución</h2>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $pago->id_pago }}</p>
            <p><strong>Clave Catastral:</strong> {{ $pago->clave_catastral }}</p>
            <p><strong>Concepto:</strong> {{ $pago->concepto }}</p>
            <p><strong>Monto:</strong> {{ $pago->monto }}</p>
            <p><strong>Fecha de Pago:</strong> {{ $pago->fecha_pago }}</p>
            <p><strong>Método de Pago:</strong> {{ $pago->metodo_pago }}</p>
            <p><strong>Estatus:</strong> {{ $pago->estatus }}</p>
            <a href="{{ route('pagos_contribuciones.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('pagos_contribuciones.edit', $pago->id_pago) }}" class="btn btn-primary">Editar</a>
        </div>
    </div>
</div>
@endsection

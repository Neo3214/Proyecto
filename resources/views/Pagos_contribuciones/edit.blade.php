@extends('Pagos_contribuciones.layout')

@section('content')
<div class="container mt-4">
    <h2>Editar Pago de Contribución</h2>
    <form action="{{ route('pagos_contribuciones.update', $pago->id_pago) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="clave_catastral" class="form-label">Clave Catastral</label>
            <input type="text" name="clave_catastral" class="form-control" value="{{ $pago->clave_catastral }}" required>
        </div>
        <div class="mb-3">
            <label for="concepto" class="form-label">Concepto</label>
            <input type="text" name="concepto" class="form-control" value="{{ $pago->concepto }}" required>
        </div>
        <div class="mb-3">
            <label for="monto" class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" value="{{ $pago->monto }}" required>
        </div>
        <div class="mb-3">
            <label for="fecha_pago" class="form-label">Fecha de Pago</label>
            <input type="date" name="fecha_pago" class="form-control" value="{{ $pago->fecha_pago }}" required>
        </div>
        <div class="mb-3">
            <label for="metodo_pago" class="form-label">Método de Pago</label>
            <input type="text" name="metodo_pago" class="form-control" value="{{ $pago->metodo_pago }}" required>
        </div>
        <div class="mb-3">
            <label for="estatus" class="form-label">Estatus</label>
            <input type="text" name="estatus" class="form-control" value="{{ $pago->estatus }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('pagos_contribuciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

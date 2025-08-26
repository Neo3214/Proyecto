@extends('predios.layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <!-- Encabezado -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Agregar Nuevo Predio</h4>
            <a href="{{ route('predios.index') }}" class="btn btn-light btn-sm">
                ← Volver
            </a>
        </div>

        <!-- Cuerpo -->
        <div class="card-body">
            <!-- Mensajes de error -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <h5 class="alert-heading">⚠️ ¡Ups! Hubo algunos problemas:</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulario -->
            <form action="{{ route('predios.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Clave Catastral</label>
                    <input type="text" name="clave_catastral" class="form-control" placeholder="Ejemplo: 1234-5678-90">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Propietario</label>
                    <input type="text" name="propietario" class="form-control" placeholder="Nombre del Propietario">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Dirección</label>
                    <textarea name="direccion" class="form-control" rows="3" placeholder="Dirección completa del predio"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Superficie (m²)</label>
                    <input type="number" name="superficie" class="form-control" placeholder="Ejemplo: 250">
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

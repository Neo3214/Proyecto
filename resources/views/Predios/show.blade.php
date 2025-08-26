@extends('predios.layout')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left mb-2">
                <h2>Detalles del Predio</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('predios.index') }}"> Volver</a>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Clave Catastral:</strong>
                {{ $predio->clave_catastral }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Propietario:</strong>
                {{ $predio->propietario }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Dirección:</strong>
                {{ $predio->direccion }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Superficie:</strong>
                {{ $predio->superficie }}
            </div>
        </div>
    </div>
@endsection
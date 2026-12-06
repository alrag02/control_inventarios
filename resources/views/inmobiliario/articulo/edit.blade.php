@extends('layouts.app')

@can('editar inmobiliarios')
@section('content')
@php($nombre_concepto = 'articulo')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><h1>{{ __('Editar '.$nombre_concepto) }}</h1></div>
                    <div class="card-body">
                        <form action="{{ route('inmobiliario.'.$nombre_concepto.'.update', $articulo->id) }}" method="POST" onsubmit="document.getElementById('btn_update').hidden = true; document.getElementById('btn_destroy') && (document.getElementById('btn_destroy').hidden = true);">
                            @method('PATCH')
                            @csrf
                            @include('inmobiliario.articulo.form')
                            <div class="float-left">
                                <button type="submit" class="btn btn-primary" id="btn_update">Guardar</button>
                                <a href="{{ route('inmobiliario.'.$nombre_concepto.'.index') }}" class="btn btn-light">Cancelar</a>
                            </div>
                        </form>
                        <div class="float-right">
                            @include('inmobiliario.'.$nombre_concepto.'.destroy')
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@endcan

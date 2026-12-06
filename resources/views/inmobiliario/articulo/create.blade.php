@extends('layouts.app')

@can('crear inmobiliarios')
@section('content')

    @php($nombre_concepto = 'articulo')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <img class="card-img-top mx-auto d-block" src="https://image.flaticon.com/icons/png/512/65/65843.png" style="width: 96px; margin: 1em" alt="Card image cap">

                    <div class="card-header"><h1>{{ __('Cree un nuevo '.$nombre_concepto) }}</h1></div>

                    <div class="card-body">
                        <form action="{{ route('inmobiliario.'.$nombre_concepto.'.store') }}" method="POST" onsubmit="document.getElementById('btn_store').hidden = true;">
                            @csrf
                            @include('inmobiliario.articulo.form')
                            <button type="submit" class="btn btn-primary" id="btn_store">Guardar</button>
                            <a href="{{ route('inmobiliario.'.$nombre_concepto.'.index') }}" class="btn btn-light">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@endcan

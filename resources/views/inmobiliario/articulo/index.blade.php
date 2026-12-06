@extends('layouts.app')

@can('consultar inmobiliarios')
@section('content')
@include('layouts.alert')
@php($nombre_concepto = 'articulo')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="form-row">
                            <div class="col-lg-2">
                                <img class="card-img-left mx-auto d-block" src="https://image.flaticon.com/icons/png/512/65/65843.png" style="width: 48px;" alt="">
                            </div>
                            <div class="col-lg-7">
                                <h1>{{ __('Lista de articulos') }}</h1>
                            </div>
                            @can('crear inmobiliarios')
                            <div class="col-lg-3 d-inline-flex p-2">
                                <a href="{{ route('inmobiliario.articulo.create') }}"><button class="btn btn-primary">Crear {{ $nombre_concepto }}</button></a>
                            </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                            <tr>
                                <th>Id</th>
                                <th>Etiqueta local</th>
                                <th>Etiqueta externa</th>
                                <th>Concepto</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>No. serie</th>
                                <th>Cantidad</th>
                                <th>Estado</th>
                                <th>Modificado el.</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($articulo as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->etiqueta_local }}</td>
                                    <td>{{ $data->etiqueta_externa }}</td>
                                    <td>{{ $data->concepto }}</td>
                                    <td>{{ $data->marca }}</td>
                                    <td>{{ $data->modelo }}</td>
                                    <td>{{ $data->numero_serie }}</td>
                                    <td>{{ $data->cantidad }}</td>
                                    <td>{{ ucfirst($data->activo_resguardo ?? '') }}</td>
                                    <td>{{ optional($data->updated_at)->format('d/M/Y h:i a') }}</td>
                                    <td>
                                        @can('editar inmobiliarios')
                                        <a href="{{ route('inmobiliario.articulo.edit', $data->id) }}" class="btn btn-light">Editar</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@include('layouts.table_datatable')

@endsection
@endcan

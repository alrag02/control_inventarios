@extends('layouts.app')

@can('consultar conceptos')
@section('content')
@include('layouts.alert')
@php($nombre_concepto = 'empleado')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="form-row">
                            <div class="col-lg-2">
                                <img class="card-img-left mx-auto d-block" src="https://image.flaticon.com/icons/png/512/126/126416.png" style="width: 48px;" alt="">
                            </div>
                            <div class="col-lg-7">
                                <h1>{{ __('Lista de '.$nombre_concepto.'s') }}</h1>
                            </div>
                            @can('crear conceptos')
                            <div class="col-lg-3 d-inline-flex p-2">
                                <a href="{{ route('inmobiliario.empleado.create') }}"><button class="btn btn-primary">Crear {{ $nombre_concepto }}</button></a>
                            </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                            <tr>
                                <th>Id</th>
                                <th>Nombre</th>
                                <th>Num. ref</th>
                                <th>Correo</th>
                                <th>Nivel</th>
                                <th>Vigencia</th>
                                <th>Modificado el.</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($empleado as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ trim($data->nombre.' '.$data->apellido_paterno.' '.$data->apellido_materno) }}</td>
                                    <td>{{ $data->num_ref }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->nivel }}</td>
                                    <td>{{ ($data->vigencia == 1) ? 'Activo' : 'En Baja' }}</td>
                                    <td>{{ optional($data->updated_at)->format('d/M/Y h:i a') }}</td>
                                    <td>
                                        @can('editar conceptos')
                                        <a href="{{ route('inmobiliario.empleado.edit', $data->id) }}" class="btn btn-light">Editar</a>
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

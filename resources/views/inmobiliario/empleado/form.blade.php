@php($empleado = $empleado ?? null)

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="inv_camp_nombre">Nombre</label>
    <input type="text" class="form-control" name="nombre" id="inv_camp_nombre" value="{{ old('nombre', optional($empleado)->nombre) }}" placeholder="Inserte el nombre aquí" maxlength="128" required>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="inv_camp_apellido_paterno">Apellido paterno</label>
        <input type="text" class="form-control" name="apellido_paterno" id="inv_camp_apellido_paterno" value="{{ old('apellido_paterno', optional($empleado)->apellido_paterno) }}" maxlength="128">
    </div>
    <div class="form-group col-md-6">
        <label for="inv_camp_apellido_materno">Apellido materno</label>
        <input type="text" class="form-control" name="apellido_materno" id="inv_camp_apellido_materno" value="{{ old('apellido_materno', optional($empleado)->apellido_materno) }}" maxlength="128">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="inv_camp_num_ref">Número de referencia</label>
        <input type="text" class="form-control" name="num_ref" id="inv_camp_num_ref" value="{{ old('num_ref', optional($empleado)->num_ref) }}" maxlength="64">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_email">Correo electrónico</label>
        <input type="email" class="form-control" name="email" id="inv_camp_email" value="{{ old('email', optional($empleado)->email) }}" maxlength="128">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_nivel">Nivel</label>
        <input type="text" class="form-control" name="nivel" id="inv_camp_nivel" value="{{ old('nivel', optional($empleado)->nivel) }}" maxlength="128">
    </div>
</div>

@can('baja conceptos')
<!-- vigencia -->
<div class="form-group">
    @php($vigencia = old('vigencia', $empleado ? $empleado->vigencia : 1))
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="vigencia" id="inv_camp_vigencia" value="1" {{ $vigencia == 1 ? 'checked' : '' }}>
        <label class="form-check-label" for="inv_camp_vigencia">Activo</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="vigencia" id="inv_camp_vigencia_baja" value="0" {{ $vigencia == 0 ? 'checked' : '' }}>
        <label class="form-check-label" for="inv_camp_vigencia_baja">En Baja</label>
    </div>
</div>
@endcan

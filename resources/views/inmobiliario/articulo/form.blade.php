@php($articulo = $articulo ?? null)

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="inv_camp_etiqueta_local">Etiqueta local</label>
        <input type="text" class="form-control" name="etiqueta_local" id="inv_camp_etiqueta_local" value="{{ old('etiqueta_local', optional($articulo)->etiqueta_local) }}" maxlength="128">
    </div>
    <div class="form-group col-md-6">
        <label for="inv_camp_etiqueta_externa">Etiqueta externa</label>
        <input type="text" class="form-control" name="etiqueta_externa" id="inv_camp_etiqueta_externa" value="{{ old('etiqueta_externa', optional($articulo)->etiqueta_externa) }}" maxlength="128">
    </div>
</div>

<div class="form-group">
    <label for="inv_camp_concepto">Concepto</label>
    <input type="text" class="form-control" name="concepto" id="inv_camp_concepto" value="{{ old('concepto', optional($articulo)->concepto) }}" maxlength="128">
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="inv_camp_marca">Marca</label>
        <input type="text" class="form-control" name="marca" id="inv_camp_marca" value="{{ old('marca', optional($articulo)->marca) }}" maxlength="128">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_modelo">Modelo</label>
        <input type="text" class="form-control" name="modelo" id="inv_camp_modelo" value="{{ old('modelo', optional($articulo)->modelo) }}" maxlength="128">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_color">Color</label>
        <input type="text" class="form-control" name="color" id="inv_camp_color" value="{{ old('color', optional($articulo)->color) }}" maxlength="128">
    </div>
</div>

<div class="form-group">
    <label for="inv_camp_descripcion">Descripción</label>
    <input type="text" class="form-control" name="descripcion" id="inv_camp_descripcion" value="{{ old('descripcion', optional($articulo)->descripcion) }}" maxlength="128">
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="inv_camp_numero_serie">Número de serie</label>
        <input type="text" class="form-control" name="numero_serie" id="inv_camp_numero_serie" value="{{ old('numero_serie', optional($articulo)->numero_serie) }}" maxlength="128">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_placas">Placas</label>
        <input type="text" class="form-control" name="placas" id="inv_camp_placas" value="{{ old('placas', optional($articulo)->placas) }}" maxlength="128">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_cantidad">Cantidad</label>
        <input type="number" min="0" class="form-control" name="cantidad" id="inv_camp_cantidad" value="{{ old('cantidad', optional($articulo)->cantidad) }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="inv_camp_fecha_adquisiscion">Fecha de adquisición</label>
        <input type="date" class="form-control" name="fecha_adquisiscion" id="inv_camp_fecha_adquisiscion" value="{{ old('fecha_adquisiscion', optional(optional($articulo)->fecha_adquisiscion)->format('Y-m-d')) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_costo">Costo</label>
        <input type="number" step="0.01" min="0" class="form-control" name="costo" id="inv_camp_costo" value="{{ old('costo', optional($articulo)->costo) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="inv_camp_num_factura">Número de factura</label>
        <input type="text" class="form-control" name="num_factura" id="inv_camp_num_factura" value="{{ old('num_factura', optional($articulo)->num_factura) }}" maxlength="128">
    </div>
</div>

<div class="form-group">
    <label for="inv_camp_activo_resguardo">Activo / Resguardo</label>
    <select class="form-select" name="activo_resguardo" id="inv_camp_activo_resguardo">
        <option value="">Sin especificar</option>
        <option value="activo" {{ old('activo_resguardo', optional($articulo)->activo_resguardo) == 'activo' ? 'selected' : '' }}>Activo</option>
        <option value="resguardo" {{ old('activo_resguardo', optional($articulo)->activo_resguardo) == 'resguardo' ? 'selected' : '' }}>Resguardo</option>
    </select>
</div>

<div class="form-group">
    <label for="inv_camp_observaciones">Observaciones</label>
    <textarea class="form-control" name="observaciones" id="inv_camp_observaciones" rows="3" maxlength="512">{{ old('observaciones', optional($articulo)->observaciones) }}</textarea>
</div>

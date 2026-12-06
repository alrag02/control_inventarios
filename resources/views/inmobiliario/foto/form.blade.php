@php($foto = $foto ?? null)

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- url -->
<div class="form-group">
    <label for="inv_camp_url">URL de la foto</label>
    <input type="text" class="form-control" name="url" id="inv_camp_url" value="{{ old('url', optional($foto)->url) }}" placeholder="Inserte la URL de la imagen aquí" maxlength="767" required>
</div>
<!-- descripcion -->
<div class="form-group">
    <label for="inv_camp_descripcion">Descripción</label>
    <input type="text" class="form-control" name="descripcion" id="inv_camp_descripcion" value="{{ old('descripcion', optional($foto)->descripcion) }}" placeholder="Descripción de la foto" maxlength="767">
</div>

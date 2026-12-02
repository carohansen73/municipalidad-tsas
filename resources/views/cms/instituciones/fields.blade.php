{{-- Nombre --}}
<div class="form-group col-sm-6">
    <label for="nombre">Nombre de la institución:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="255" value="{{ old('nombre', $institucion->nombre ?? '') }}">
</div>

{{-- Telefono --}}
<div class="form-group col-sm-6">
    <label for="telefono">Teléfono:</label>
    <input type="text" name="telefono" id="telefono" class="form-control" maxlength="255" value="{{ old('telefono', $institucion->telefono ?? '') }}">
</div>

{{-- Direccion --}}
<div class="form-group col-sm-12">
    <label for="direccion">Dirección:</label>
    <input type="text" name="direccion" id="direccion" class="form-control" maxlength="255" value="{{ old('direccion', $institucion->direccion ?? '') }}">
</div>

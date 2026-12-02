<!-- Nombre Field -->
<div class="form-group col-sm-6">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="191" value="{{ old('nombre', $archivos->nombre ?? '') }}">
</div>

<!-- Nombre Agradable Field -->
<div class="form-group col-sm-6">
    <label for="nombre_agradable">Nombre Agradable:</label>
    <input type="text" name="nombre_agradable" id="nombre_agradable" class="form-control" maxlength="191" value="{{ old('nombre_agradable', $archivos->nombre_agradable ?? '') }}">
</div>

<!-- Seccion Id Field -->
<div class="form-group col-sm-6">
    <label for="seccion_id">Seccion Id:</label>
    <input type="number" name="seccion_id" id="seccion_id" class="form-control" value="{{ old('seccion_id', $archivos->seccion_id ?? '') }}">
</div>

<!-- Sub Seccion Field -->
<div class="form-group col-sm-6">
    <label for="sub_seccion">Sub Seccion:</label>
    <input type="text" name="sub_seccion" id="sub_seccion" class="form-control" maxlength="191" value="{{ old('sub_seccion', $archivos->sub_seccion ?? '') }}">
</div>
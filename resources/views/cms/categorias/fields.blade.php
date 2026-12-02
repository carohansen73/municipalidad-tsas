<!-- Nombre Field -->
<div class="form-group col-sm-6">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="100" value="{{ old('nombre', $categoria->nombre ?? '') }}">
</div>
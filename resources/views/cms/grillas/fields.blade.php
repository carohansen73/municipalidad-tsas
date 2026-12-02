<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="191" value="{{ old('titulo', $grilla->titulo ?? '') }}">
</div>

<!-- Descripcion Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripcion:</label>
    <textarea name="descripcion" id="descripcion" class="form-control" cols="50" rows="10">{{ old('descripcion', $grilla->descripcion ?? '') }}</textarea>
</div>

<!-- Fecha Field -->
<div class="form-group col-sm-6">
    <label for="fecha">Fecha:</label>
    <input type="text" name="fecha" class="form-control" id="fecha" value="{{ old('fecha', $grilla->fecha ?? '') }}">
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#fecha').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            useCurrent: true,
            sideBySide: true
        })
    </script>
@endpush
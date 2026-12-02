<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="60" value="{{ old('titulo', $situacionFinanciera->titulo ?? '') }}">
</div>

<!-- Area Field -->
<div class="form-group col-sm-6">
    <label for="area">Area:</label>
    <select name="area" id="area" class="form-control">
        @foreach ($areas as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('area', $situacionFinanciera->area ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

<!-- Anio Field -->
<div class="form-group col-sm-6">
    <label for="anio">Año:</label>

    <select name="anio" id="anio" class="form-control">
        @foreach ($anios as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('anio', $situacionFinanciera->anio ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

</div>

<!-- Periodo Field -->
<div class="form-group col-sm-6">
    <label for="periodo">Periodo:</label>
    <select name="periodo" id="periodo" class="form-control">
        @foreach ($periodos as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('periodo', $situacionFinanciera->periodo ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>


<!-- Nombre Field -->
<div class="form-group col-sm-12">
<div class="custom-file">
    <label for="nombre" class="custom-file-label">Cargar archivo</label>
    <input type="file" name="nombre" id="nombre" class="custom-file-input " accept="application/pdf">
</div>

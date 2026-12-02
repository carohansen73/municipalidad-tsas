<!-- Titulo Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" value="{{ old('titulo', $reporteEconomico->titulo ?? '') }}">
</div>

<!-- Periodo Field -->
<div class="form-group col-sm-6">
    <label for="periodo">Periodo:</label>
    <select name="periodo" id="periodo" class="form-control">
        @foreach ($periodos as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('periodo', $reporteEconomico->periodo ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

<!-- Anio Field -->
<div class="form-group col-sm-6">
    <label for="anio">Anio:</label>
    <select name="anio" id="anio" class="form-control">
        @foreach ($anios as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('anio', $reporteEconomico->anio ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

</div>

<!-- Sector Field -->
<div class="form-group col-sm-6">
    <label for="sector">Sector:</label>
    <select name="sector" id="sector" class="form-control">
        @foreach ($areas as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('sector', $reporteEconomico->sector ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

<!-- Archivo Field -->
<div class="form-group col-sm-12 col-lg-12">
    <div div class="custom-file">
        <label for="nombre_arch" class="custom-file-label">cargar archivo:</label>
        <input type="file" name="nombre_arch" id="nombre_arch" class="custom-file-input " accept="application/pdf">
    </div>
</div>


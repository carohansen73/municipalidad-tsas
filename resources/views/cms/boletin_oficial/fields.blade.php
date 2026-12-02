
<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="45" value="{{ old('titulo', $boletinOficial->titulo ?? '') }}">
</div>

<!-- Descripcion Field -->
<div class="form-group col-sm-6">
    <label for="descripcion">Descripcion:</label>
    <input type="text" name="descripcion" id="descripcion" class="form-control" maxlength="265" value="{{ old('descripcion', $boletinOficial->descripcion ?? '') }}">
</div>

<!-- Orden Field -->
<div class="form-group col-sm-6">
    <label for="orden">Orden:</label>
    <input type="number" name="orden" id="orden" class="form-control" value="{{ old('orden', $boletinOficial->orden ?? '') }}">
</div>

@if(!isset($boletinOficial))
    <!-- Tipo Field -->
    <div class="form-group col-sm-6">
        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo" class="form-control" required>
            @foreach ($tipos as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) old('tipo', $boletinOficial->tipo ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    </div>
@endif

@if(!isset($boletinOficial))
    <!-- Anio Field -->
    <div class="form-group col-sm-6">
        <label for="anio">Anio:</label>
        <select name="anio" id="anio" class="form-control">
            @foreach ($anios as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) old('anio', $boletinOficial->anio ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    </div>
@endif

<!-- Mes Field -->
<div class="form-group col-sm-6">
    <label for="mes">Mes:</label>
    <select name="mes" id="mes" class="form-control">
        @foreach ($meses as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('mes', $boletinOficial->mes ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>


{{-- SI SE PUEDE ACTUALIZAR, SACAR EL REQUIRED, PORQUE SI NO seleccionas un nuevo archivo TOMA COMO QUE EL CAMPO ESTA VACIO! --}}

{{-- @if(!isset($boletinOficial)) --}}
    <!-- Archivo (nombre Field) -->
    <div class="form-group col-sm-10">
        <label for="nombre"> Archivo</label>
        <div class="input-group">
            <span class="input-group-btn">
                <span class="btn btn-primary" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
                <input name="nombre" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;"  accept="application/pdf" type="file" >
            </span>
            @if (isset($boletinOficial) && ($boletinOficial->nombre))
                <span class="form-control">{{$boletinOficial->nombre}}</span>
            @else
                <span class="form-control"></span>
            @endif

        </div>
        <p class="help-block">El formato permitido es pdf.</p>
    </div>

    <div class="form-group col-sm-2 mt-lg-5">
        {{-- @else
        <div class="form-group col-sm-2"> --}}
{{-- @endif --}}

<!-- Publica Field -->

    <div class="form-check">
        <input type="hidden" name="publica" class="form-check-input" value="0">
        <input type="checkbox" name="publica" id="publica" value="1" class="form-check-input" @checked(old('publica', $boletinOficial->publica ?? false))>
        <label for="publica" class="form-check-label">Publica</label>
    </div>
</div>


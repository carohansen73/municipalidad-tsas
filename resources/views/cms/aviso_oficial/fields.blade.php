<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="100" value="{{ old('titulo', $avisoOficial->titulo ?? '') }}">
</div>

<!-- Descripcion Field -->
<div class="form-group col-sm-6">
    <label for="descripcion">Descripcion:</label>
    <input type="text" name="descripcion" id="descripcion" class="form-control" maxlength="300" value="{{ old('descripcion', $avisoOficial->descripcion ?? '') }}">
</div>

<!-- Area Field -->
<div class="form-group col-sm-6">
    <label for="area">Area:</label>
    <select name="area" id="area" class="form-control">
        @foreach ($areas as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('area', $avisoOficial->area ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

<!-- Fecha Field -->
<div class="form-group col-sm-6">
    <label for="fecha">Fecha:</label>
    <input type="text" name="fecha" class="form-control" id="fecha" value="{{ old('fecha', $avisoOficial->fecha ?? '') }}">
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#fecha').datetimepicker({
            format: 'YYYY-MM-DD',
            useCurrent: true,
            sideBySide: true
        })
    </script>
@endpush

{{-- SI SE PUEDE ACTUALIZAR, SACAR EL REQUIRED, PORQUE SI NO ACTUALIZAS TOMA COMO QUE EL CAMPO ESTA VACIO! --}}
{{-- @if(!isset($avisoOficial)) --}}
 <!-- Nombre Field -->
    <div class="form-group col-sm-12">
        <label for="nombre"> Archivo</label>
        <div class="input-group">
            <span class="input-group-btn">
                <span class="btn btn-primary" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
                <input name="nombre" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;"  accept="application/pdf" type="file" >
            </span>
            @if (isset($avisoOficial) && ($avisoOficial->nombre))
                <span class="form-control">{{$avisoOficial->nombre}}</span>
            @else
                <span class="form-control"></span>
            @endif

        </div>
        <p class="help-block">El formato permitido es pdf.</p>
    </div>
{{-- @endif --}}

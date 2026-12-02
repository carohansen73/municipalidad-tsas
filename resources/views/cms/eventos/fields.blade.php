@push('third_party_stylesheets')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" integrity="sha384-Vh3Vqtlg6hMZ+IvHz4CNfftJxpVDzx0goO9b4ECMD15HcLHtoCUUXYgsFrvN+fgn" crossorigin="anonymous" rel="stylesheet">
@endpush

@push('third_party_scripts')

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" integrity="sha384-tBLz28MeJJUXRcXrlNxPzl9V3iBhZz2buE5K37XPFyxvSyt5VgEv9wU6rzrzhsom" crossorigin="anonymous"></script>

@endpush


<!-- Nombre Field -->
<div class="form-group col-sm-6">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="180" value="{{ old('nombre', $evento->nombre ?? '') }}">
</div>

<!-- Seccion Id Field -->
<div class="form-group col-lg-3 col-sm-6 ps-0">
    <label for="seccion_id">Seccion:</label>
    <select name="seccion_id" id="seccion_id" class="form-control ">
        @foreach ($secciones as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('seccion_id', $evento->seccion_id ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

<!-- Seccion Id Field -->
<div class="form-group col-lg-3 col-sm-6 ps-0">
    <label for="categoria_id">Categoria:</label>
    <select name="categoria_id" id="categoria_id" class="form-control ">
        @foreach ($categorias as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('categoria_id', $evento->categoria_id ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

    <!-- Descripcion Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripcion:</label>
    <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="10">{{ old('descripcion', $evento->descripcion ?? '') }}</textarea>
</div>


<!-- Fecha Inicio Field -->
<div class="row form-group col-sm-12">
    <div class="form-group col-sm-6">
        <label for="fecha_inicio">Fecha Inicio:</label>
        <input type="text" name="fecha_inicio" class="form-control" id="fecha_inicio" value="{{ old('fecha_inicio', $evento->fecha_inicio ?? '') }}">
    </div>


    @push('page_scripts')
        <script type="text/javascript">
            $('#fecha_inicio').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
            $('#fecha_fin').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
            //select2
            $(document).ready(function() {
                $('.js-example-basic-multiple').select2();
                $('#descripcion').summernote({
                    tabsize: 2,
                    height: 300
                });
            });
            //summernote

        </script>

    @endpush

    <!-- Fecha Fin Field -->
    <div class="form-group col-sm-6">
        <label for="fecha_fin">Fecha Fin:</label>
        <input type="text" name="fecha_fin" class="form-control" id="fecha_fin" value="{{ old('fecha_fin', $evento->fecha_fin ?? '') }}">
    </div>


</div>


{{-- <div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="img" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="img" class="custom-file-input " id="img">
    </div>
</div> --}}


<div class="form-group col-sm-12">
    <label for="img">Foto del evento*</label>
    <div class="input-group">
        <span class="input-group-btn">
            <span class="btn btn-primary" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
            <input name="img" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;" type="file" accept="image/png, image/jpg, image/jpeg, image/jfif" >
        </span>
        @if (isset($evento) && ($evento->img))
            <span class="form-control">{{$evento->img}}</span>
        @else
            <span class="form-control"></span>
        @endif
    </div>
    <p class="help-block">Los formatos permitidos son jpg, png, jpeg.</p>
    {{-- @if ($errors->has('front_document'))
        <span class="text-danger">
            {{ $errors->first('front_document') }}
        </span>
    @endif            --}}
</div>

@if (isset($evento) && ($evento->img))
<div class="form-group col-sm-12">
    <div class="col-md-6">

        <img src="{{ asset('storage/eventos/' . $evento->img) }}" alt="..." class="thumbnail" width="360" height="auto">

    </div>

</div>
@endif


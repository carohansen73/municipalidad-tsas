
@push('third_party_stylesheets')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" integrity="sha384-Vh3Vqtlg6hMZ+IvHz4CNfftJxpVDzx0goO9b4ECMD15HcLHtoCUUXYgsFrvN+fgn" crossorigin="anonymous" rel="stylesheet">
@endpush

@push('third_party_scripts')

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" integrity="sha384-tBLz28MeJJUXRcXrlNxPzl9V3iBhZz2buE5K37XPFyxvSyt5VgEv9wU6rzrzhsom" crossorigin="anonymous"></script>

@endpush

<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="191" value="{{ old('titulo', $convocatorias->titulo ?? '') }}">
</div>

<!-- Descripcion Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripcion:</label>
    <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="10">{{ old('descripcion', $convocatorias->descripcion ?? '') }}</textarea>
</div>

@push('page_scripts')
    <script type="text/javascript">
        //select2
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
            $('#descripcion').summernote({
                tabsize: 2,
                height: 200
            });
        });
        //summernote
    </script>
@endpush

<!-- Telefono Field -->
<div class="form-group col-sm-6">
    <label for="telefono">Telefono:</label>
    <input type="text" name="telefono" id="telefono" class="form-control" maxlength="30" value="{{ old('telefono', $convocatorias->telefono ?? '') }}">
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" class="form-control" maxlength="100" value="{{ old('email', $convocatorias->email ?? '') }}">
</div>



<!-- archivo Field -->
<div class="form-group col-sm-6">
    <p class="mb-2"> <strong> PDF con información o reglamento:  </strong> </p>
    <div class="custom-file">


        <label for="archivo" class="custom-file-label">Cargar archivo</label>
        <input type="file" name="archivo" id="archivo" class="custom-file-input form-control" accept="application/pdf">
        <p class="help-block"> Adjuntar únicamente un PDF con información o reglamentos.</p>

    </div>
</div>

<!-- link Field -->
<div class="form-group col-sm-6">
    <label for="link">Enlace de inscripción online:</label>
    <input type="text" name="link" id="link" class="form-control" maxlength="100" value="{{ old('link', $convocatorias->link ?? '') }}">
    <p class="help-block">Ingresar únicamente el enlace de inscripción online.</p>
</div>

<!-- Img Field -->
<div class="form-group col-sm-12">
    <label for="img">Foto</label>
    <div class="input-group">
        <span class="input-group-btn">
            <span class="btn btn-primary" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
            <input name="img" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;" type="file" accept="image/png, image/jpg, image/jpeg, image/jfif" >
        </span>
        @if (isset($convocatorias) && ($convocatorias->img))
            <span class="form-control">{{$convocatorias->img}}</span>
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

@if (isset($convocatorias) && ($convocatorias->img))
<div class="form-group col-sm-12">
    <div class="col-md-6">

        <img src="{{ asset('storage/fdt/' . $convocatorias->img) }}" alt="..." class="thumbnail" width="280" height="320">

    </div>

</div>
@endif

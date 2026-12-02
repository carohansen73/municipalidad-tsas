
@push('third_party_stylesheets')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" integrity="sha384-Vh3Vqtlg6hMZ+IvHz4CNfftJxpVDzx0goO9b4ECMD15HcLHtoCUUXYgsFrvN+fgn" crossorigin="anonymous" rel="stylesheet">
@endpush

@push('third_party_scripts')

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" integrity="sha384-tBLz28MeJJUXRcXrlNxPzl9V3iBhZz2buE5K37XPFyxvSyt5VgEv9wU6rzrzhsom" crossorigin="anonymous"></script>

@endpush

<!-- Seccion Id Field -->
<div class="form-group col-sm-6">
    <label for="seccion_id">Seccion:</label>


    <select name="seccion_id" id="seccion_id" class="form-control ">
        @foreach ($secciones as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('seccion_id', $seccionInformacion->seccion_id ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

</div>

<!-- Titulo Field -->
<div class="form-group col-sm-6">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="191" value="{{ old('titulo', $seccionInformacion->titulo ?? '') }}">
</div>

<!-- Informacion Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="informacion">Informacion:</label>
    <textarea name="informacion" class="form-control" id="informacion" cols="50" rows="10">{{ old('informacion', $seccionInformacion->informacion ?? '') }}</textarea>
</div>

@push('page_scripts')
    <script type="text/javascript">

        //select2
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
            $('#informacion').summernote({
                tabsize: 2,
                height: 300
            });
        });
        //summernote

    </script>
@endpush


<!-- Img 2 Field -->
@if(isset($seccionInformacion))
    @foreach ($seccionInformacion->galeria as $img )
        <div class="form-group col-sm-4">

            <label for="img">Img</label>
            <div class="input-group">
                <span class="input-group-btn mb-2">
                    <span class="btn btn-primary btn-sm" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
                    <input name="img" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;" type="file" accept="image/png, image/jpg, image/jpeg, image/jfif" >
                </span>
                @if($img->img)
                    <span class="form-control form-control-sm">{{$img->img}}</span>
                @else
                    <span class="form-control"></span>
                @endif
            </div>

            <div class="form-group col-sm-12">
                <div class="col-md-6">
                    <img src="{{ asset('storage/secciones/' .$img->img) }}" alt="..." class="thumbnail" width="280" height="210">
                </div>
            </div>
        </div>
    @endforeach

@else

    <label for="img">Img</label>
    <div class="input-group">
        <span class="input-group-btn mb-2">
            <span class="btn btn-primary btn-sm" onclick="$(this).parent().find('input[type=file]').click();">Seleccionar</span>
            <input name="img" onchange="$(this).parent().parent().find('.form-control').html($(this).val().split(/[\\|/]/).pop());" style="display: none;" type="file" accept="image/png, image/jpg, image/jpeg, image/jfif" >
        </span>
        <span class="form-control"></span>
    </div>

@endif



{{-- <!-- Img 3 Field -->
<div class="form-group col-sm-6">
    <label for="img_3">Img 3:</label>
    <input type="text" name="img_3" id="img_3" class="form-control" maxlength="191" value="{{ old('img_3', $seccionInformacion->img_3 ?? '') }}">
</div>

<!-- Img 4 Field -->
<div class="form-group col-sm-6">
    <label for="img_4">Img 4:</label>
    <input type="text" name="img_4" id="img_4" class="form-control" maxlength="191" value="{{ old('img_4', $seccionInformacion->img_4 ?? '') }}">
</div> --}}



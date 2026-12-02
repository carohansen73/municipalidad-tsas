{{-- Editor de texto --}}
@push('third_party_stylesheets')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" integrity="sha384-Vh3Vqtlg6hMZ+IvHz4CNfftJxpVDzx0goO9b4ECMD15HcLHtoCUUXYgsFrvN+fgn" crossorigin="anonymous" rel="stylesheet">
@endpush

@push('third_party_scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" integrity="sha384-tBLz28MeJJUXRcXrlNxPzl9V3iBhZz2buE5K37XPFyxvSyt5VgEv9wU6rzrzhsom" crossorigin="anonymous"></script>
@endpush


{{-- Titulo --}}
<div class="form-group col-sm-12">
    <label for="titulo">Titulo:</label>
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="30" value="{{ old('titulo', $licitacion->titulo ?? '') }}">
</div>

<!-- Descripcion  -->
<div class="form-group col-sm-12 col-lg-12">

    <label for="descripcion">Descripcion:</label>
    <div class="alert alert-info">
        En este ítem debe cargarse toda la información relacionada a las licitaciones,
        incluyendo: Tipos de licitación(fogones, kioscos, etc.), valores, fechas,etc.
    </div>
    <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="10">{{ old('descripcion', $licitacion->descripcion ?? '') }}</textarea>
</div>

@push('page_scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#descripcion').summernote({
                tabsize: 2,
                height: 300
            });

        });
    </script>
@endpush

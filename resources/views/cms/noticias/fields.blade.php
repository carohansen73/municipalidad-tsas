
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
    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="180" value="{{ old('titulo', $noticia->titulo ?? '') }}">
</div>

<!-- Descripcion Field -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripcion:</label>
    <textarea name="descripcion" id="descripcion" class="form-control" cols="50" rows="10">{{ old('descripcion', $noticia->descripcion ?? '') }}</textarea>
</div>

<!-- Fecha Field -->
<div class="form-group col-sm-6">
    <label for="fecha">Fecha:</label>
    <input type="text" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', $noticia->fecha ?? '') }}">
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#fecha').datetimepicker({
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

<!-- Categoria Field -->
<div class="form-group col-sm-6">
    <label for="categorias">Categoria:</label>

    @php
        $categoriasSeleccionadas = old('categorias', isset($noticia) ? $noticia->categorias->pluck('id')->all() : []);
    @endphp
    <select name="categorias[]" id="categorias[]" class="form-control js-example-basic-multiple" multiple="multiple">
        @foreach ($categorias as $id => $nombre)
            <option value="{{ $id }}" @selected(in_array($id, (array) $categoriasSeleccionadas))>{{ $nombre }}</option>
        @endforeach
    </select>
</div>


<!-- Publicada Field -->
<div class="form-group col-sm-3">
    <div class="form-check">
        <input type="hidden" name="publicada" value="0" class="form-check-input">
        <input type="checkbox" name="publicada" id="publicada" value="1" class="form-check-input" @checked(old('publicada', $noticia->publicada ?? false))>
        <label for="publicada" class="form-check-label">Publicada</label>
    </div>
</div>


<!-- Destacada Field -->
<div class="form-group col-sm-3">
    <div class="form-check">
        <input type="hidden" name="destacada" value="0" class="form-check-input">
        <input type="checkbox" name="destacada" id="destacada" value="1" class="form-check-input" @checked(old('destacada', $noticia->destacada ?? false))>
        <label for="destacada" class="form-check-label">Destacada</label>
    </div>
</div>

<!-- imagenes  -->
<div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="imagenes" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="imagenes[]" id="imagenes[]" class="custom-file-input" accept="image/*">
    </div>
</div>
<div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="imagenes" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="imagenes[]" id="imagenes[]" class="custom-file-input">
    </div>
</div>
<div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="imagenes" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="imagenes[]" id="imagenes[]" class="custom-file-input">
    </div>
</div>
<div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="imagenes" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="imagenes[]" id="imagenes[]" class="custom-file-input">
    </div>
</div>
<div class="form-group col-sm-12">
    <div class="custom-file">
        <label for="imagenes" class="custom-file-label">Cargar imagen:</label>
        <input type="file" name="imagenes[]" id="imagenes[]" class="custom-file-input">
    </div>
</div>

{{-- <div class="input-group mb-3">

    <div class="custom-file">
      <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
      <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
    </div>
  </div>
 --}}





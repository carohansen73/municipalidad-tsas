{{-- Editor de texto --}}
@push('third_party_stylesheets')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" integrity="sha384-Vh3Vqtlg6hMZ+IvHz4CNfftJxpVDzx0goO9b4ECMD15HcLHtoCUUXYgsFrvN+fgn" crossorigin="anonymous" rel="stylesheet">
@endpush

@push('third_party_scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" integrity="sha384-tBLz28MeJJUXRcXrlNxPzl9V3iBhZz2buE5K37XPFyxvSyt5VgEv9wU6rzrzhsom" crossorigin="anonymous"></script>
@endpush

@push('page_css')
<style>
.bootstrap-datetimepicker-widget {
    color: #000;
}
</style>
@endpush


{{-- Los errores ya se muestran una vez en create.blade.php / edit.blade.php --}}

<div class="col-sm-12 mb-3">
    <h2> General </h2>
</div>

{{-- Año de la edición --}}
<div class="form-group col-sm-4">
    <label for="edicion_anio">Año de la edición:</label>
    <input type="number" name="edicion_anio" id="edicion_anio" class="form-control" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('edicion_anio', $tickets->edicion_anio ?? '') }}">
</div>

{{-- Activa --}}
<div class="form-group col-sm-4">
    <label for="activa">Edición activa:</label>
    <div>
        <input type="hidden" name="activa" value="0">
        <input type="checkbox" name="activa" id="activa" value="1" @checked(old('activa', $tickets->activa ?? false))> Activa
    </div>
</div>

<!-- Descripcion  -->
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripcion:</label>
    <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="10">{{ old('descripcion', $tickets->descripcion ?? '') }}</textarea>
</div>



<div class="col-sm-12 mb-3">
    <hr>
    <h2> Venta Presencial </h2>
</div>

{{-- Estado venta presencial --}}
<div class="form-group col-sm-6">
    <label for="estado_venta_presencial">Estado venta presencial:</label>
    <select name="estado_venta_presencial" id="estado_venta_presencial" class="form-control">
        @foreach ([
            'proximamente' => 'Próximamente',
            'activa' => 'Activa',
            'finalizada' => 'Finalizada'
        ] as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('estado_venta_presencial', $tickets->estado_venta_presencial ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

{{-- Fecha inicio presencial --}}
<div class="form-group col-sm-6">
    <label for="fecha_inicio_presencial">Fecha inicio venta presencial:</label>
    <input type="text" name="fecha_inicio_presencial" class="form-control" id="fecha_inicio_presencial" value="{{ old('fecha_inicio_presencial', $tickets->fecha_inicio_presencial ?? '') }}">
</div>

{{-- Lugar presencial --}}
<div class="form-group col-sm-12">
    <label for="lugar_presencial">Lugar de venta presencial:</label>
    <input type="text" name="lugar_presencial" id="lugar_presencial" class="form-control" maxlength="191" value="{{ old('lugar_presencial', $tickets->lugar_presencial ?? '') }}">
</div>

{{-- Horarios presencial --}}
<div class="form-group col-sm-12">
    <label for="horarios_presencial">Horarios venta presencial:</label>
    <textarea name="horarios_presencial" class="form-control" rows="4" id="horarios_presencial" cols="50">{{ old('horarios_presencial', $tickets->horarios_presencial ?? '') }}</textarea>
</div>

<div class="col-sm-12 mb-3">
    <hr>
    <h2> Venta Online </h2>
</div>

{{-- Estado venta online --}}
<div class="form-group col-sm-6">
    <label for="estado_venta_online">Estado venta online:</label>
    <select name="estado_venta_online" id="estado_venta_online" class="form-control">
        @foreach ([
            'proximamente' => 'Próximamente',
            'activa' => 'Activa',
            'finalizada' => 'Finalizada'
        ] as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('estado_venta_online', $tickets->estado_venta_online ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

{{-- Fecha inicio online --}}
<div class="form-group col-sm-6">
    <label for="fecha_inicio_online">Fecha inicio venta online:</label>
    <input type="text" name="fecha_inicio_online" class="form-control" id="fecha_inicio_online" value="{{ old('fecha_inicio_online', $tickets->fecha_inicio_online ?? '') }}">
</div>

{{-- URL venta online --}}
<div class="form-group col-sm-12">
    <label for="url_venta_online">URL boletería online:</label>
    <input type="text" name="url_venta_online" id="url_venta_online" class="form-control" placeholder="https://" value="{{ old('url_venta_online', $tickets->url_venta_online ?? '') }}">
</div>

<div class="col-sm-12 mb-3">
    <hr>
    <h2> Contacto </h2>
</div>

{{-- WhatsApp --}}
<div class="form-group col-sm-6">
    <label for="whatsapp">WhatsApp consultas:</label>
    <input type="text" name="whatsapp" id="whatsapp" class="form-control" placeholder="2983-417777" value="{{ old('whatsapp', $tickets->whatsapp ?? '') }}">
</div>

{{-- Email --}}
<div class="form-group col-sm-6">
    <label for="email">Email consultas:</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $tickets->email ?? '') }}">
</div>


@push('page_scripts')
<script type="text/javascript">
    $('#fecha_inicio_presencial').datetimepicker({
        format: 'YYYY-MM-DD',
        useCurrent: false
    });

    $('#fecha_inicio_online').datetimepicker({
        format: 'YYYY-MM-DD HH:mm',
        sideBySide: true,
        useCurrent: false,
        showTodayButton: true,
        showClear: true,
        showClose: true
    });

     $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
            $('#descripcion').summernote({
                tabsize: 2,
                height: 300
            });
            $('#horarios_presencial').summernote({
            tabsize: 2,
            height: 200,
            placeholder: 'Ej: Lunes a viernes de 8 a 22 hs'
        });
        });
</script>
@endpush

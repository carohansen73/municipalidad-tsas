@php
    $taller = $taller ?? null;
    $modoEdicion = $taller !== null;

    $modalidades = [
        'gratuita' => 'Gratuita',
        'arancelada' => 'Arancelada',
    ];

    $diasSemana = [
        'lunes' => 'Lunes',
        'martes' => 'Martes',
        'miercoles' => 'Miércoles',
        'jueves' => 'Jueves',
        'viernes' => 'Viernes',
        'sabado' => 'Sábado',
        'domingo' => 'Domingo',
    ];

    // En el alta arrancamos con un solo lugar en blanco; al editar, uno por cada
    // actividad (lugar) que ya tenga cargada el taller.
    $lugaresExistentes = $modoEdicion ? $taller->actividades : collect();
@endphp

{{-- Los errores ya se muestran una vez en create.blade.php / edit.blade.php --}}

<div class="col-sm-12 mb-3">
    <h2>Datos generales</h2>
</div>

{{-- Nombre --}}
<div class="form-group col-sm-8">
    <label for="nombre">Nombre del taller:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="255" value="{{ old('nombre', $taller->nombre ?? '') }}">
</div>

{{-- Categoria --}}
<div class="form-group col-sm-4">
    <label for="categoria_id">Categoría:</label>
    <select name="categoria_id" id="categoria_id" class="form-control">
        <option value="">Seleccionar...</option>
        @foreach ($categorias as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('categoria_id', $taller->categoria_id ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

{{-- Publico --}}
<div class="form-group col-sm-4">
    <label for="publico_id">Público destinatario:</label>
    <select name="publico_id" id="publico_id" class="form-control">
        <option value="">Seleccionar...</option>
        @foreach ($publicos as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('publico_id', $taller->publico_id ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>

@if ($modoEdicion)
    {{-- Activo (solo se puede tocar desde editar, en el alta siempre nace activo) --}}
    <div class="form-group col-sm-4">
        <label for="activo">Taller activo:</label>
        <div>
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $taller->activo ?? false))> Activo
        </div>
    </div>
@endif

{{-- Descripcion --}}
<div class="form-group col-sm-12 col-lg-12">
    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" class="form-control" rows="4" cols="50">{{ old('descripcion', $taller->descripcion ?? '') }}</textarea>
</div>

<div class="col-sm-12 mb-3">
    <hr>
    <h2>Lugares donde se dicta</h2>
    <p class="text-muted">Cada lugar combina institución, instructor, modalidad y sus propios horarios.</p>
</div>

<div class="col-sm-12">
    <div id="lugares-container">
        @forelse ($lugaresExistentes as $index => $actividad)
            <div class="lugar-item card card-secondary mb-3" data-lugar-index="{{ $index }}">
                <div class="card-body">
                    @include('cms.talleres.partials.lugar-fields', [
                        'index' => $index,
                        'actividad' => $actividad,
                        'deleteUrl' => route('talleres.actividades.destroy', [$taller, $actividad]),
                        'instituciones' => $instituciones,
                        'modalidades' => $modalidades,
                        'diasSemana' => $diasSemana,
                        'modoEdicion' => $modoEdicion,
                    ])
                </div>
            </div>
        @empty
            <div class="lugar-item card card-secondary mb-3" data-lugar-index="0">
                <div class="card-body">
                    @include('cms.talleres.partials.lugar-fields', [
                        'index' => 0,
                        'actividad' => null,
                        'instituciones' => $instituciones,
                        'modalidades' => $modalidades,
                        'diasSemana' => $diasSemana,
                        'modoEdicion' => $modoEdicion,
                    ])
                </div>
            </div>
        @endforelse
    </div>

    <button type="button" id="btn-add-lugar" class="btn btn-outline-primary mb-3">
        <i class="fas fa-plus"></i> Agregar otro lugar
    </button>
</div>

{{-- Template (oculto) para clonar un nuevo lugar --}}
<template id="lugar-template">
    <div class="lugar-item card card-secondary mb-3" data-lugar-index="__LUGAR__">
        <div class="card-body">
            @include('cms.talleres.partials.lugar-fields', [
                'index' => '__LUGAR__',
                'actividad' => null,
                'instituciones' => $instituciones,
                'modalidades' => $modalidades,
                'diasSemana' => $diasSemana,
                'modoEdicion' => $modoEdicion,
            ])
        </div>
    </div>
</template>

{{-- Template (oculto) para clonar un nuevo horario dentro de un lugar --}}
<template id="horario-template">
    @include('cms.talleres.partials.horario-fields', [
        'lugarIndex' => '__LUGAR__',
        'index' => '__HORARIO__',
        'horario' => null,
        'diasSemana' => $diasSemana,
    ])
</template>

@push('page_scripts')
<script type="text/javascript">
    $(document).ready(function () {
        var lugarIndex = $('#lugares-container .lugar-item').length;
        var csrfToken = '{{ csrf_token() }}';

        function toggleCosto($lugarItem) {
            var modalidad = $lugarItem.find('.lugar-modalidad').val();
            var $costo = $lugarItem.find('.campo-costo');

            if (modalidad === 'arancelada') {
                $costo.show();
            } else {
                $costo.hide();
                $costo.find('input').val('');
            }
        }

        // Estado inicial del campo costo en los lugares ya renderizados
        $('#lugares-container .lugar-item').each(function () {
            toggleCosto($(this));
        });

        // Agregar lugar
        $('#btn-add-lugar').on('click', function () {
            var html = $('#lugar-template').html().split('__LUGAR__').join(lugarIndex);
            var $nuevoLugar = $(html);

            $('#lugares-container').append($nuevoLugar);
            toggleCosto($nuevoLugar);

            lugarIndex++;
        });

        // Quitar lugar: si ya existe en la base (tiene URL de borrado), se elimina
        // de una al tocar el botón, con confirmación. Si es un lugar recién agregado
        // en esta misma sesión de edición (todavía no guardado), solo se saca del form.
        $(document).on('click', '.btn-remove-lugar', function () {
            var $boton = $(this);
            var deleteUrl = $boton.data('delete-url');

            if (deleteUrl) {
                if (!confirm('¿Eliminar este lugar y sus horarios? Esta acción no se puede deshacer.')) {
                    return;
                }

                var $form = $('<form>', { method: 'POST', action: deleteUrl });
                $form.append($('<input>', { type: 'hidden', name: '_token', value: csrfToken }));
                $form.append($('<input>', { type: 'hidden', name: '_method', value: 'DELETE' }));
                $('body').append($form);
                $form.submit();
                return;
            }

            $boton.closest('.lugar-item').remove();
        });

        // Mostrar/ocultar costo según la modalidad elegida
        $(document).on('change', '.lugar-modalidad', function () {
            toggleCosto($(this).closest('.lugar-item'));
        });

        // Agregar horario dentro de un lugar
        $(document).on('click', '.btn-add-horario', function () {
            var $lugarItem = $(this).closest('.lugar-item');
            var lugarIdx = $lugarItem.data('lugar-index');
            var $horariosContainer = $lugarItem.find('.horarios-container');
            var horarioIndex = $horariosContainer.data('horario-count');

            var html = $('#horario-template').html()
                .split('__LUGAR__').join(lugarIdx)
                .split('__HORARIO__').join(horarioIndex);

            $horariosContainer.append($(html));
            $horariosContainer.data('horario-count', horarioIndex + 1);
        });

        // Quitar horario (siempre debe quedar al menos uno por lugar)
        $(document).on('click', '.btn-remove-horario', function () {
            var $horariosContainer = $(this).closest('.horarios-container');

            if ($horariosContainer.find('.horario-item').length > 1) {
                $(this).closest('.horario-item').remove();
            }
        });
    });
</script>
@endpush

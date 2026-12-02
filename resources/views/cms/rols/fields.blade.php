<!-- Name Field -->
<div class="form-group col-sm-12">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" class="form-control" maxlength="255" value="{{ old('name', $rol->name ?? '') }}">
</div>

<!-- Guard Name Field -->
{{-- <div class="form-group col-sm-6">
    <label for="guard_name">Guard Name:</label>
    <input type="text" name="guard_name" id="guard_name" class="form-control" maxlength="255" value="{{ old('guard_name', $rol->guard_name ?? '') }}">
</div> --}}
<div class="form-group col-sm-12">

    <h1>lista de permisos</h1>
</div>

@php
    $permisosSeleccionados = array_map('intval', old('permissions', isset($rol) ? $rol->permissions->pluck('id')->all() : []));
@endphp

@foreach ($permisos as $permiso)

<!-- Destacada Field -->
<div class="form-group col-sm-3">
    <div class="form-check">

        <input type="checkbox" name="permissions[]" id="permission-{{ $permiso->id }}" value="{{ $permiso->id }}" class="form-check-input" @checked(in_array($permiso->id, $permisosSeleccionados))>
        <label for="permission-{{ $permiso->id }}" class="form-check-label">{{ $permiso->descripcion }}</label>
    </div>
</div>

@endforeach

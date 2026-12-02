<!-- Nombre Field -->
<div class="form-group col-sm-6">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="60" value="{{ old('nombre', $user->nombre ?? '') }}">
</div>
<!-- Apellido Field -->
<div class="form-group col-sm-6">
    <label for="apellido">Apellido:</label>
    <input type="text" name="apellido" id="apellido" class="form-control" maxlength="60" value="{{ old('apellido', $user->apellido ?? '') }}">
</div>
<!-- mail Field -->
<div class="form-group col-sm-6">
    <label for="email">Mail:</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email ?? '') }}">
</div>
<!-- rol Field -->
<div class="form-group col-sm-6">
    <label for="rol">Rol:</label>

    <select name="rol" id="rol" class="form-control">
        @foreach ($rols as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old('rol', $user->rol ?? null) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

</div>

<!-- password Field -->
<div class="form-group col-sm-6">
    <label for="password">Contraseña:</label>
    <input type="password" name="password" id="password" class="form-control">
</div>
<!-- password Field -->
{{-- <div class="form-group col-sm-6">
    <label for="password_confirmation">Retype password:</label>
    <input type="text" name="password_confirmation" id="password_confirmation" class="form-control" maxlength="60" value="{{ old('password_confirmation', $user->password_confirmation ?? '') }}">
</div> --}}



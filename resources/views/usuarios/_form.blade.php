<div class="grid">
    <label>
        Nombre completo
        <input
            type="text"
            name="name"
            value="{{ old('name', $usuario->name) }}"
            maxlength="100"
            required
        >
        @error('name')
            <small>{{ $message }}</small>
        @enderror
    </label>

    <label>
        Correo electrónico
        <input
            type="email"
            name="email"
            value="{{ old('email', $usuario->email) }}"
            maxlength="150"
            required
        >
        @error('email')
            <small>{{ $message }}</small>
        @enderror
    </label>
</div>

<label>
    Rol del usuario
    <select name="rol" required>
        <option value="">Selecciona un rol</option>

        @foreach (\App\Models\User::ROLES as $valor => $nombre)
            <option value="{{ $valor }}"
                @selected(old('rol', $usuario->rol) === $valor)>
                {{ $nombre }}
            </option>
        @endforeach
    </select>

    @error('rol')
        <small>{{ $message }}</small>
    @enderror
</label>

<div class="grid">
    <label>
        Contraseña
        <input
            type="password"
            name="password"
            minlength="8"
            @if (!$usuario->exists) required @endif
        >
        @error('password')
            <small>{{ $message }}</small>
        @enderror
    </label>

    <label>
        Confirmar contraseña
        <input
            type="password"
            name="password_confirmation"
            minlength="8"
            @if (!$usuario->exists) required @endif
        >
    </label>
</div>

@if ($usuario->exists)
    <small>Deja la contraseña vacía si no deseas cambiarla.</small>
@endif

<button type="submit">
    {{ $usuario->exists ? 'Actualizar usuario' : 'Crear usuario' }}
</button>
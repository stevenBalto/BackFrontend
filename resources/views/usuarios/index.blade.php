<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mantenimiento de Usuarios</title>
    <link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
</head>
<body>
    <div class="container">
        <h1>Mantenimiento de Usuarios</h1>

        @if(session('ok'))
            <div class="alert">
                {{ session('ok') }}
            </div>
        @endif

        <div class="card">
            <h3>Agregar Usuario</h3>
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="input-group">
                        <input type="text" name="nombre" placeholder="Nombre del usuario" value="{{ old('nombre') }}">
                        @error('nombre')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="input-group">
                        <input type="text" name="contrasena" placeholder="Contraseña" value="{{ old('contrasena') }}">
                        @error('contrasena')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn" type="submit">Guardar Usuario</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            @if($usuarios->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Contraseña</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                            <tr>
                                <td><strong>#{{ $usuario->id }}</strong></td>
                                <td>{{ $usuario->nombre }}</td>
                                <td>{{ $usuario->contrasena }}</td>
                                <td class="actions-cell">
                                    <form action="{{ route('usuarios.update', $usuario) }}" method="POST" class="action-form">
                                        @csrf
                                        @method('PUT')
                                        <div class="update-form">
                                            <input type="text" name="nombre" placeholder="Nuevo nombre" value="{{ $usuario->nombre }}">
                                            <input type="text" name="contrasena" placeholder="Nueva contraseña" value="{{ $usuario->contrasena }}">
                                            <button class="btn btn-update" type="submit">Actualizar</button>
                                        </div>
                                    </form>
                                    <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="action-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit" onclick="return confirm('¿Estás seguro de que quieres eliminar este usuario?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <h3>No hay usuarios registrados</h3>
                    <p>Agrega tu primer usuario usando el formulario de arriba</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    @if ($errors->any())
        <div style="color:red">
            {{ $errors->first() }}
        </div>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <p>
            <label>Correo</label><br>
            <input type="email" name="email" required autofocus>
        </p>
        <p>
            <label>Contraseña</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <label>
                <input type="checkbox" name="remember">Recordarme
            </label>
        </p>
        <button type="submit">Iniciar sesión</button>
    </form>
    <p>
        <a href="{{ route('register') }}">Crear cuenta</a>
    </p>
</body>
</html>
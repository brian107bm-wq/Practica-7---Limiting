<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar contraseña</title>
</head>
<body>
    <h1>Confirmar contraseña</h1>
    <p>Por seguridad, confirma tu contraseña para continuar.</p>

    @if ($errors->any())
        <div style="color:red">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm.store') }}">
        @csrf
        <p>
            <label>Contraseña</label><br>
            <input type="password" name="password" required autofocus>
        </p>
        <button type="submit">Confirmar</button>
    </form>
</body>
</html>
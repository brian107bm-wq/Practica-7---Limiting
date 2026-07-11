<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Autenticación de dos factores</title>
</head>
<body>
<h2>Verificación de dos factores</h2>
@if(session('status'))
    <p>{{ session('status') }}</p>
@endif
<form method="POST" action="/two-factor-challenge">
    @csrf
    <label>Código de autenticación:</label>
    <input 
        type="text" 
        name="code"
        required
        autofocus
    >
    @error('code')
        <p style="color:red">{{ $message }}</p>
    @enderror
    <button type="submit">Verificar</button>
</form>


<hr>
<h3>¿No tienes el autenticador?</h3>
<form method="POST" action="/two-factor-challenge">
    @csrf
    <label>Código de recuperación:</label>
    <input type="text" name="recovery_code">

    @error('recovery_code')
        <p style="color:red">
            {{ $message }}
        </p>
    @enderror
    <button type="submit">Usar código de recuperación</button>
</form>
</body>
</html>
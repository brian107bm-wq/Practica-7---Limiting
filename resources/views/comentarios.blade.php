<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica CSRF y XSS</title>

    <!-- Token CSRF para peticiones AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            margin:40px;
            background:#f4f4f4;
        }

        .contenedor{
            max-width:700px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.15);
        }

        textarea{
            width:100%;
            height:120px;
        }

        button{
            padding:10px 20px;
            margin-top:15px;
        }

        .mensaje{
            background:#d4edda;
            color:#155724;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Formulario de comentarios</h2>
        @if(session('mensaje'))
            <div class="mensaje">
                {{ session('mensaje') }}
            </div>
        @endif
        <form method="POST" action="/comentarios">
            @csrf
            <label>Nombre</label><br>
            <input type="text" name="nombre"><br><br>

            <label>Comentario</label><br>
            <textarea name="comentario"></textarea><br>

            <button type="submit">Enviar comentario</button>
        </form>
        <hr>
        <h3>Comentario almacenado</h3>

        @if(isset($nombre))
            <p><strong>Nombre:</strong> {{ $nombre }}</p>
        @endif

        @if(isset($comentario))
            <p><strong>Comentario:</strong></p>

            <!-- Seguro -->
            <div style="border:1px solid #ccc; padding:10px;">
                {{ $comentario }}
            </div>
        @endif
    </div>
</body>
</html>
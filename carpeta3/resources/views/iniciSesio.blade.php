<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inici de Sessió</title>
</head>
<body>
    <h1>Inici de Sessió</h1>
    
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/iniciasesio" method="POST">
        @csrf
        <div>
            <label for="identificacio">Identificació:</label>
            <input type="text" id="identificacio" name="identificacio" required>
        </div>
        <div>
            <label for="contrasenya">Contrasenya:</label>
            <input type="password" id="contrasenya" name="contrasenya" required>
        </div>
        <button type="submit">Iniciar Sessió</button>
    </form>
    <br>
    <button onclick="window.location.href='/'">Tornar</button>
</body>
</html>

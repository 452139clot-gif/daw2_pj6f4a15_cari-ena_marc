<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Consultor</title>
</head>
<body>
    <h1>Benvingut Consultor</h1>
    <p>Aquest és el menú del consultor.</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Tancar sessió</button>
    </form>
</body>
</html>

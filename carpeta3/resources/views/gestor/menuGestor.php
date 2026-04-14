<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Gestor</title>
</head>
<body>
    <h1>Benvingut Gestor</h1>
    <p>Aquest és el menú del gestor.</p>
    <form method="POST" action="/logout">
        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
        <button type="submit">Tancar sessió</button>
    </form>
</body>
</html>

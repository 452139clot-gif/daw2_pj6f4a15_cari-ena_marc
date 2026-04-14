<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detalls del Campionat</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .section { margin-bottom: 15px; }
        .label { font-weight: bold; width: 200px; display: inline-block; }
        .footer { margin-top: 50px; font-size: 0.8em; text-align: center; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Fitxa Tècnica del Campionat</h1>
        <h2>{{ $campionat->nombre_campeonato }}</h2>
    </div>

    <div class="section">
        <p><span class="label">ID / Índex:</span> {{ $campionat->id }}</p>
        <p><span class="label">Nivell Participant:</span> {{ $campionat->nivel_participante }}</p>
        <p><span class="label">Ubicació:</span> {{ $campionat->ubicacion }}</p>
        <p><span class="label">Data d'Inici:</span> {{ $campionat->fecha_inicio->format('d/m/Y') }}</p>
        <p><span class="label">Inscrits Màxims:</span> {{ $campionat->inscritos_maximos }}</p>
        <p><span class="label">Cuota d'Inscripció:</span> {{ number_format($campionat->cuota_inscripcion, 2) }} €</p>
        <p><span class="label">Fons de Premis:</span> {{ number_format($campionat->fondo_premios, 2) }} €</p>
        <p><span class="label">És Oficial:</span> {{ $campionat->es_oficial ? 'Sí (Federat FIDE)' : 'No (Club Privat)' }}</p>
        <p><span class="label">Número de Rondes:</span> {{ $campionat->numero_rondas }}</p>
        <p><span class="label">Ritme de Joc:</span> {{ $campionat->ritmo_juego }}</p>
        <p><span class="label">ELO Mínim:</span> {{ $campionat->elo_minimo }}</p>
        <p><span class="label">Email Organitzador:</span> {{ $campionat->email_organizador }}</p>
    </div>

    <div class="footer">
        <p>Document generat automàticament per l'aplicació Campionats d'Escacs.</p>
        <p>© {{ date('Y') }} - CFGS Desenvolupament d'Aplicacions Web</p>
    </div>
</body>
</html>

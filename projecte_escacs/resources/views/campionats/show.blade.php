@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Detalls del Campionat: {{ $campionat->nombre_campeonato }}</h3>
        <a href="{{ route('campionats.pdf', $campionat) }}" class="btn btn-danger">Descarregar PDF</a>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <p><strong>ID / Índex:</strong> {{ $campionat->id }}</p>
                <p><strong>Nivell Participant:</strong> {{ $campionat->nivel_participante }}</p>
                <p><strong>Ubicació:</strong> {{ $campionat->ubicacion }}</p>
                <p><strong>Data d'Inici:</strong> {{ $campionat->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Inscrits Màxims:</strong> {{ $campionat->inscritos_maximos }}</p>
                <p><strong>Cuota d'Inscripció:</strong> {{ number_format($campionat->cuota_inscripcion, 2) }} €</p>
            </div>
            <div class="col-md-6 mb-3">
                <p><strong>Fons de Premis:</strong> {{ number_format($campionat->fondo_premios, 2) }} €</p>
                <p><strong>És Oficial:</strong> {{ $campionat->es_oficial ? 'Sí (Federat FIDE)' : 'No (Club Privat)' }}</p>
                <p><strong>Número de Rondes:</strong> {{ $campionat->numero_rondas }}</p>
                <p><strong>Ritme de Joc:</strong> {{ $campionat->ritmo_juego }}</p>
                <p><strong>ELO Mínim:</strong> {{ $campionat->elo_minimo }}</p>
                <p><strong>Email Organitzador:</strong> {{ $campionat->email_organizador }}</p>
            </div>
        </div>
        
        <hr>
        <div class="text-muted small">
            Creat el: {{ $campionat->created_at->format('d/m/Y H:i') }} | 
            Última actualització: {{ $campionat->updated_at->format('d/m/Y H:i') }}
        </div>
    </div>
</div>

<div class="d-flex justify-content-between">
    <a href="{{ route('campionats.index') }}" class="btn btn-outline-secondary">Tornar a la llista</a>
    @can('access-campionats-crud')
        <div>
            <a href="{{ route('campionats.edit', $campionat) }}" class="btn btn-info text-white">Editar</a>
            <form action="{{ route('campionats.destroy', $campionat) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Estàs segur?')">Esborrar</button>
            </form>
        </div>
    @endcan
</div>
@endsection

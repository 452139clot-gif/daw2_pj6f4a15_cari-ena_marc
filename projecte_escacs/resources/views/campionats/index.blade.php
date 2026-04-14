@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Campionats d'Escacs (Vista Resumida)</h1>
    @can('is-gestor')
        <a href="{{ route('campionats.create') }}" class="btn btn-success">Nou Campionat</a>
    @endcan
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Índex (PK)</th>
                    <th>Nom del Campionat</th>
                    <th>Nivell Participant</th>
                    <th class="text-end">Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($campionats as $campionat)
                    <tr>
                        <td>{{ $campionat->id }}</td>
                        <td>{{ $campionat->nombre_campeonato }}</td>
                        <td><span class="badge bg-info text-dark">{{ $campionat->nivel_participante }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('campionats.show', $campionat) }}" class="btn btn-sm btn-primary">Detalls</a>
                            <a href="{{ route('campionats.pdf', $campionat) }}" class="btn btn-sm btn-danger text-white">PDF</a>
                            
                            @can('is-gestor')
                                <a href="{{ route('campionats.edit', $campionat) }}" class="btn btn-sm btn-info text-white">Editar</a>
                                <form action="{{ route('campionats.destroy', $campionat) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Estàs segur d\'esborrar aquest campionat?')">Esborrar</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-between">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Tornar al Dashboard</a>
</div>
@endsection

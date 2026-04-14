@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white py-3">
                <h3 class="mb-0">Editar Campionat: {{ $campionat->nombre_campeonato }}</h3>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('campionats.update', $campionat) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre_campeonato" class="form-label">Nom del Campionat</label>
                            <input type="text" name="nombre_campeonato" id="nombre_campeonato" class="form-control @error('nombre_campeonato') is-invalid @enderror" value="{{ old('nombre_campeonato', $campionat->nombre_campeonato) }}" required>
                            @error('nombre_campeonato') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nivel_participante" class="form-label">Nivell Participant</label>
                            <select name="nivel_participante" id="nivel_participante" class="form-select @error('nivel_participante') is-invalid @enderror" required>
                                @foreach(['Grandes Maestros', 'Maestros', 'Experto', 'Intermedio', 'Principiante'] as $nivel)
                                    <option value="{{ $nivel }}" {{ old('nivel_participante', $campionat->nivel_participante) == $nivel ? 'selected' : '' }}>{{ $nivel }}</option>
                                @endforeach
                            </select>
                            @error('nivel_participante') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ubicacion" class="form-label">Ubicació</label>
                            <input type="text" name="ubicacion" id="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror" value="{{ old('ubicacion', $campionat->ubicacion) }}" required>
                            @error('ubicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">Data d'Inici</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" value="{{ old('fecha_inicio', $campionat->fecha_inicio->format('Y-m-d')) }}" required>
                            @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="inscritos_maximos" class="form-label">Inscrits Màxims</label>
                            <input type="number" name="inscritos_maximos" id="inscritos_maximos" class="form-control @error('inscritos_maximos') is-invalid @enderror" value="{{ old('inscritos_maximos', $campionat->inscritos_maximos) }}" required>
                            @error('inscritos_maximos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="cuota_inscripcion" class="form-label">Cuota Inscripció (€)</label>
                            <input type="number" step="0.01" name="cuota_inscripcion" id="cuota_inscripcion" class="form-control @error('cuota_inscripcion') is-invalid @enderror" value="{{ old('cuota_inscripcion', $campionat->cuota_inscripcion) }}" required>
                            @error('cuota_inscripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="fondo_premios" class="form-label">Fons de Premis (€)</label>
                            <input type="number" step="0.01" name="fondo_premios" id="fondo_premios" class="form-control @error('fondo_premios') is-invalid @enderror" value="{{ old('fondo_premios', $campionat->fondo_premios) }}" required>
                            @error('fondo_premios') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="es_oficial" class="form-label">És Oficial (FIDE)?</label>
                            <select name="es_oficial" id="es_oficial" class="form-select @error('es_oficial') is-invalid @enderror" required>
                                <option value="1" {{ old('es_oficial', $campionat->es_oficial) == '1' ? 'selected' : '' }}>Sí</option>
                                <option value="0" {{ old('es_oficial', $campionat->es_oficial) == '0' ? 'selected' : '' }}>No</option>
                            </select>
                            @error('es_oficial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="numero_rondas" class="form-label">Número de Rondes</label>
                            <input type="number" name="numero_rondas" id="numero_rondas" class="form-control @error('numero_rondas') is-invalid @enderror" value="{{ old('numero_rondas', $campionat->numero_rondas) }}" required>
                            @error('numero_rondas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="ritmo_juego" class="form-label">Ritme de Joc</label>
                            <select name="ritmo_juego" id="ritmo_juego" class="form-select @error('ritmo_juego') is-invalid @enderror" required>
                                @foreach(['Bullet', 'Blitz', 'Rápido', 'Estándar'] as $ritmo)
                                    <option value="{{ $ritmo }}" {{ old('ritmo_juego', $campionat->ritmo_juego) == $ritmo ? 'selected' : '' }}>{{ $ritmo }}</option>
                                @endforeach
                            </select>
                            @error('ritmo_juego') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="elo_minimo" class="form-label">ELO Mínim</label>
                            <input type="number" name="elo_minimo" id="elo_minimo" class="form-control @error('elo_minimo') is-invalid @enderror" value="{{ old('elo_minimo', $campionat->elo_minimo) }}" required>
                            @error('elo_minimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email_organizador" class="form-label">Email Organitzador</label>
                            <input type="email" name="email_organizador" id="email_organizador" class="form-control @error('email_organizador') is-invalid @enderror" value="{{ old('email_organizador', $campionat->email_organizador) }}" required>
                            @error('email_organizador') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('campionats.index') }}" class="btn btn-outline-secondary">Cancel·lar</a>
                        <button type="submit" class="btn btn-primary">Actualitzar Campionat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

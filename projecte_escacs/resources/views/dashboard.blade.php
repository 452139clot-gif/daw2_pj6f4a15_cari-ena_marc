@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid mb-4" style="max-width: 200px;">
                <h1 class="display-4 fw-bold mb-3">Benvingut al Panell de Control</h1>
                <p class="lead text-muted mb-4">Gestió de Campionats d'Escacs i Usuaris de l'aplicació.</p>
                
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="{{ route('campionats.index') }}" class="btn btn-primary btn-lg px-4">Gestionar Campionats</a>
                    
                    @can('is-gestor')
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-lg px-4">Gestionar Usuaris</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

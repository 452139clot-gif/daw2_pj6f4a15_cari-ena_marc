@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5">
                <h1 class="mb-4">Informació de l'Aplicació</h1>
                <p class="lead">Projecte PJ6 - Campionats d'Escacs</p>
                <p>Aquesta aplicació permet la gestió integral de tornejos i campionats d'escacs, així com el control dels usuaris del sistema.</p>
                <hr>
                <h5>Tecnologies Utilitzades:</h5>
                <ul>
                    <li>Laravel 12 (Framework PHP)</li>
                    <li>MySQL (Sistema de base de dades)</li>
                    <li>Bootstrap 5 (Framework CSS)</li>
                    <li>DomPDF (Generació de documents PDF)</li>
                </ul>
                <div class="mt-4">
                    <a href="/" class="btn btn-primary px-4">Tornar a l'Inici</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

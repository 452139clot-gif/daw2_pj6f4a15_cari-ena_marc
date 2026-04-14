<?php

namespace App\Http\Controllers;

use App\Models\Campionat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class CampionatController extends Controller
{
    public function index()
    {
        $campionats = Campionat::all(['id', 'nombre_campeonato', 'nivel_participante']);
        return view('campionats.index', compact('campionats'));
    }

    public function show(Campionat $campionat)
    {
        return view('campionats.show', compact('campionat'));
    }

    public function create()
    {
        Gate::authorize('access-campionats-crud');
        return view('campionats.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('access-campionats-crud');
        $request->validate([
            'nombre_campeonato' => 'required|string|unique:campionats',
            'nivel_participante' => 'required|in:Grandes Maestros,Maestros,Experto,Intermedio,Principiante',
            'ubicacion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'inscritos_maximos' => 'required|integer|min:1',
            'cuota_inscripcion' => 'required|numeric|min:0',
            'fondo_premios' => 'required|numeric|min:0',
            'es_oficial' => 'required|boolean',
            'numero_rondas' => 'required|integer|min:1',
            'ritmo_juego' => 'required|in:Bullet,Blitz,Rápido,Estándar',
            'elo_minimo' => 'required|integer|min:0',
            'email_organizador' => 'required|email',
        ]);

        Campionat::create($request->all());

        return redirect()->route('campionats.index')->with('success', 'Campionat creat correctament.');
    }

    public function edit(Campionat $campionat)
    {
        Gate::authorize('access-campionats-crud');
        return view('campionats.edit', compact('campionat'));
    }

    public function update(Request $request, Campionat $campionat)
    {
        Gate::authorize('access-campionats-crud');
        $request->validate([
            'nombre_campeonato' => 'required|string|unique:campionats,nombre_campeonato,' . $campionat->id,
            'nivel_participante' => 'required|in:Grandes Maestros,Maestros,Experto,Intermedio,Principiante',
            'ubicacion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'inscritos_maximos' => 'required|integer|min:1',
            'cuota_inscripcion' => 'required|numeric|min:0',
            'fondo_premios' => 'required|numeric|min:0',
            'es_oficial' => 'required|boolean',
            'numero_rondas' => 'required|integer|min:1',
            'ritmo_juego' => 'required|in:Bullet,Blitz,Rápido,Estándar',
            'elo_minimo' => 'required|integer|min:0',
            'email_organizador' => 'required|email',
        ]);

        $campionat->update($request->all());

        return redirect()->route('campionats.index')->with('success', 'Campionat actualitzat correctament.');
    }

    public function destroy(Campionat $campionat)
    {
        Gate::authorize('access-campionats-crud');
        $campionat->delete();
        return redirect()->route('campionats.index')->with('success', 'Campionat eliminat correctament.');
    }

    public function exportPdf(Campionat $campionat)
    {
        $pdf = Pdf::loadView('campionats.pdf', compact('campionat'));
        return $pdf->download('detalls_campionat_' . $campionat->id . '.pdf');
    }
}

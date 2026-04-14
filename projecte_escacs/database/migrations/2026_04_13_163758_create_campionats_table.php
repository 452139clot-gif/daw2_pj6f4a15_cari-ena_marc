<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campionats', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_campeonato')->unique();
            $table->enum('nivel_participante', ['Grandes Maestros', 'Maestros', 'Experto', 'Intermedio', 'Principiante']);
            $table->string('ubicacion');
            $table->date('fecha_inicio');
            $table->integer('inscritos_maximos');
            $table->float('cuota_inscripcion');
            $table->float('fondo_premios');
            $table->boolean('es_oficial');
            $table->integer('numero_rondas');
            $table->enum('ritmo_juego', ['Bullet', 'Blitz', 'Rápido', 'Estándar']);
            $table->integer('elo_minimo');
            $table->string('email_organizador');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campionats');
    }
};

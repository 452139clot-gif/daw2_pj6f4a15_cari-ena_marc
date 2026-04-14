<?php

namespace Database\Factories;

use App\Models\Campionat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campionat>
 */
class CampionatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre_campeonato' => fake()->unique()->sentence(3),
            'nivel_participante' => fake()->randomElement(['Grandes Maestros', 'Maestros', 'Experto', 'Intermedio', 'Principiante']),
            'ubicacion' => fake()->city(),
            'fecha_inicio' => fake()->date(),
            'inscritos_maximos' => fake()->numberBetween(10, 200),
            'cuota_inscripcion' => fake()->randomFloat(2, 5, 100),
            'fondo_premios' => fake()->randomFloat(2, 100, 10000),
            'es_oficial' => fake()->boolean(),
            'numero_rondas' => fake()->numberBetween(5, 11),
            'ritmo_juego' => fake()->randomElement(['Bullet', 'Blitz', 'Rápido', 'Estándar']),
            'elo_minimo' => fake()->numberBetween(0, 2800),
            'email_organizador' => fake()->safeEmail(),
        ];
    }
}

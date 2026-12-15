<?php

namespace Database\Factories;

use App\Models\Comentario;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComentarioFactory extends Factory
{
    protected $model = Comentario::class;

    public function definition(): array
    {
        return [
            'producto_id' => Producto::inRandomOrder()->value('id') ?? 1,
            'email' => $this->faker->safeEmail(),
            'comentario' => $this->faker->sentence(10),
            'ranking' => $this->faker->numberBetween(1, 5),
            'ip' => $this->faker->ipv4(),
            'aprobado' => $this->faker->boolean(65),
        ];
    }
}
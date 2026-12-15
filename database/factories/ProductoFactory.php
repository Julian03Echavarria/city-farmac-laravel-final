<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre' => ucfirst($this->faker->words(3, true)),
            'descripcion' => $this->faker->sentence(12),
            'modelo' => strtoupper($this->faker->bothify('MOD-###')),
            'precio' => $this->faker->randomFloat(2, 2500, 45000),
            'imagen' => 'productos/default.jpg',
            'destacado' => $this->faker->boolean(35),
            'activo' => $this->faker->boolean(80),
            'categoria_id' => Categoria::inRandomOrder()->value('id') ?? 1,
            'marca_id' => Marca::inRandomOrder()->value('id') ?? 1,
        ];
    }
}
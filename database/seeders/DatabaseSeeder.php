<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Marca;
use App\Models\Perfil;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Perfiles
        $perfilAdmin = Perfil::firstOrCreate(
            ['nombre' => 'Administrador'],
            [
                'secciones' => ['dashboard', 'productos', 'categorias', 'marcas', 'comentarios', 'usuarios', 'perfiles'],
                'activo' => true,
            ]
        );

        $perfilEditor = Perfil::firstOrCreate(
            ['nombre' => 'Editor de Catálogo'],
            [
                'secciones' => ['dashboard', 'productos', 'categorias', 'marcas', 'comentarios'],
                'activo' => true,
            ]
        );

        // 2. Usuarios
        User::firstOrCreate(
            ['email' => 'admin@cityfarmac.com'],
            [
                'name' => 'Administrador City Farmac',
                'password' => 'admin1234',
                'perfil_id' => $perfilAdmin->id,
                'activo' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'editor@cityfarmac.com'],
            [
                'name' => 'Editor Catálogo',
                'password' => 'editor1234',
                'perfil_id' => $perfilEditor->id,
                'activo' => true,
            ]
        );

        // 3. Marcas
        $laRoche = Marca::firstOrCreate(['nombre' => 'La Roche-Posay'], ['activo' => true]);
        $eucerin = Marca::firstOrCreate(['nombre' => 'Eucerin'], ['activo' => true]);
        $bayer = Marca::firstOrCreate(['nombre' => 'Bayer'], ['activo' => true]);
        $vichy = Marca::firstOrCreate(['nombre' => 'Vichy'], ['activo' => true]);

        // 4. Categorías principales y subcategorías
        $dermo = Categoria::firstOrCreate(
            ['nombre' => 'Dermocosmética', 'categoria_padre_id' => null],
            ['activo' => true]
        );
        $protectores = Categoria::firstOrCreate(
            ['nombre' => 'Protectores Solares', 'categoria_padre_id' => $dermo->id],
            ['activo' => true]
        );
        $hidratantes = Categoria::firstOrCreate(
            ['nombre' => 'Cremas Hidratantes', 'categoria_padre_id' => $dermo->id],
            ['activo' => true]
        );

        $farmacia = Categoria::firstOrCreate(
            ['nombre' => 'Farmacia', 'categoria_padre_id' => null],
            ['activo' => true]
        );
        $analgesicos = Categoria::firstOrCreate(
            ['nombre' => 'Analgésicos', 'categoria_padre_id' => $farmacia->id],
            ['activo' => true]
        );

        // 5. Productos
        $p1 = Producto::firstOrCreate(
            ['nombre' => 'Anthelios UVMune 400 Fluido Invisible FPS 50+'],
            [
                'modelo' => 'ANT-400',
                'precio' => 34500.00,
                'descripcion' => 'Protector solar facial de muy alta protección UVA/UVB, textura fluida ultra ligera y resistente al agua.',
                'imagen' => 'anthelios.jpg',
                'categoria_id' => $protectores->id,
                'marca_id' => $laRoche->id,
                'destacado' => true,
                'activo' => true,
            ]
        );

        $p2 = Producto::firstOrCreate(
            ['nombre' => 'Hyaluron-Filler Crema de Día FPS 15'],
            [
                'modelo' => 'HF-DIA15',
                'precio' => 41200.00,
                'descripcion' => 'Crema hidratante anti-edad con ácido hialurónico de alto y bajo peso molecular para piel normal a mixta.',
                'imagen' => 'hyaluron.jpg',
                'categoria_id' => $hidratantes->id,
                'marca_id' => $eucerin->id,
                'destacado' => true,
                'activo' => true,
            ]
        );

        $p3 = Producto::firstOrCreate(
            ['nombre' => 'Minéral 89 Concentrado Fortificante'],
            [
                'modelo' => 'MIN-89',
                'precio' => 38900.00,
                'descripcion' => 'Booster diario con 89% de Agua Volcánica de Vichy y ácido hialurónico puro para hidratar y reforzar la piel.',
                'imagen' => 'mineral89.jpg',
                'categoria_id' => $hidratantes->id,
                'marca_id' => $vichy->id,
                'destacado' => true,
                'activo' => true,
            ]
        );

        $p4 = Producto::firstOrCreate(
            ['nombre' => 'Actron 600 Rápida Acción x 20 Cápsulas'],
            [
                'modelo' => 'ACT-600',
                'precio' => 8950.00,
                'descripcion' => 'Analgésico y antiinflamatorio en cápsulas blandas de gelatina para alivio rápido de dolores musculares y de cabeza.',
                'imagen' => 'actron600.jpg',
                'categoria_id' => $analgesicos->id,
                'marca_id' => $bayer->id,
                'destacado' => false,
                'activo' => true,
            ]
        );

        // 6. Comentarios (aprobados y pendientes para moderar)
        if (Comentario::count() === 0) {
            Comentario::create([
                'producto_id' => $p1->id,
                'email' => 'maria.gomez@gmail.com',
                'comentario' => 'No deja la piel grasa y se absorbe al instante. Lo uso todos los días.',
                'puntaje' => 5,
                'aprobado' => true,
            ]);

            Comentario::create([
                'producto_id' => $p2->id,
                'email' => 'lucas.perez@hotmail.com',
                'comentario' => 'Muy buena hidratación, aunque el envase podría traer un poco más.',
                'puntaje' => 4,
                'aprobado' => true,
            ]);

            Comentario::create([
                'producto_id' => $p3->id,
                'email' => 'sofia.ruiz@gmail.com',
                'comentario' => 'Excelente textura, esperando ver resultados después de un mes de uso.',
                'puntaje' => 5,
                'aprobado' => false,
            ]);
        }
    }
}
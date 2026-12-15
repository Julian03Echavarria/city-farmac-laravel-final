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
        // Perfiles y usuario administrador
        $perfilAdmin = Perfil::firstOrCreate(
            ['nombre' => 'Administrador'],
            [
                'secciones' => ['dashboard', 'productos', 'categorias', 'marcas', 'comentarios', 'usuarios', 'perfiles'],
                'activo' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@cityfarmac.com'],
            [
                'name' => 'Administrador City Farmac',
                'password' => 'admin1234',
                'perfil_id' => $perfilAdmin->id,
                'activo' => true,
            ]
        );

        // 5 Marcas
        $marcasData = [
            ['nombre' => 'La Roche-Posay', 'activo' => true],
            ['nombre' => 'Eucerin', 'activo' => true],
            ['nombre' => 'Vichy', 'activo' => true],
            ['nombre' => 'Bayer', 'activo' => true],
            ['nombre' => 'Genomma Lab', 'activo' => true],
        ];

        $marcas = collect($marcasData)->map(
            fn ($m) => Marca::firstOrCreate(['nombre' => $m['nombre']], ['activo' => $m['activo']])
        )->values();

        // 3 Categorías principales con 2 subcategorías cada una (9 categorías en total)
        $arbolCategorias = [
            'Dermocosmética' => ['Protectores Solares', 'Cremas Hidratantes'],
            'Farmacia' => ['Analgésicos', 'Cuidado Respiratorio'],
            'Cuidado Personal' => ['Higiene Corporal', 'Cuidado Capilar'],
        ];

        $subcategorias = collect();

        foreach ($arbolCategorias as $nombrePadre => $hijas) {
            $padre = Categoria::firstOrCreate(
                ['nombre' => $nombrePadre, 'categoria_padre_id' => null],
                ['activo' => true]
            );

            foreach ($hijas as $nombreHija) {
                $sub = Categoria::firstOrCreate(
                    ['nombre' => $nombreHija, 'categoria_padre_id' => $padre->id],
                    ['activo' => true]
                );
                $subcategorias->push($sub);
            }
        }

        // 20 Productos (incluyendo destacados e inactivos)
        $productosBase = [
            ['Anthelios UVMune 400 FPS 50+', 'ANT-400', 34500.00, 0, 0, true, true],
            ['Anthelios XL Gel-Crema Toque Seco', 'ANT-XL', 31900.00, 0, 0, true, true],
            ['Hyaluron-Filler Crema de Día FPS 15', 'HF-DIA', 41200.00, 0, 1, true, true],
            ['Hyaluron-Filler Contorno de Ojos', 'HF-OJO', 36800.00, 0, 1, false, true],
            ['Minéral 89 Concentrado Fortificante', 'MIN-89', 38900.00, 1, 2, true, true],
            ['Normaderm Phytosolution Gel Purificante', 'ND-PHY', 29400.00, 1, 2, false, true],
            ['Actron 600 Rápida Acción x 20 Cápsulas', 'ACT-600', 8950.00, 2, 3, true, true],
            ['Bayaspirina Forte x 20 Comprimidos', 'BAY-FRT', 6400.00, 2, 3, false, true],
            ['Qura Plus Jarabe x 120 ml', 'QUR-120', 11200.00, 3, 3, false, true],
            ['Vick Vaporub Ungüento x 50 g', 'VCK-50', 7800.00, 3, 4, true, true],
            ['Asepxia Jabón Liquido Exfoliante', 'ASE-JBN', 5600.00, 4, 4, false, true],
            ['Tafirol 1g x 24 Comprimidos', 'TAF-1G', 7200.00, 2, 4, false, true],
            ['Dermaglós Emulsión Corporal x 250 ml', 'DGL-250', 14800.00, 4, 1, true, true],
            ['Dercos Champú Anticaspa Sensible', 'DRC-SHP', 24500.00, 5, 2, false, true],
            ['Cicaplast Baume B5+ Reparador x 40 ml', 'CIC-B5', 22900.00, 1, 0, true, true],
            ['Eucerin pH5 Gel de Ducha x 400 ml', 'PH5-400', 19300.00, 4, 1, false, true],
            ['Ibuprofeno 400mg x 20 Comprimidos', 'IBU-400', 4900.00, 2, 3, false, false],
            ['Gel Antiséptico de Manos x 250 ml', 'ANT-250', 4300.00, 4, 4, false, false],
            ['Serum Hidratante Intensivo Nocturno', 'SRM-NOC', 33000.00, 1, 0, true, false],
            ['Loción Capilar Fortificante x 150 ml', 'LOC-150', 18700.00, 5, 2, false, false],
        ];

        $productos = collect();

        foreach ($productosBase as [$nombre, $modelo, $precio, $subIdx, $marcaIdx, $destacado, $activo]) {
            $prod = Producto::firstOrCreate(
                ['nombre' => $nombre],
                [
                    'modelo' => $modelo,
                    'precio' => $precio,
                    'descripcion' => "Producto {$nombre} disponible en City Farmac con respaldo de farmacia y perfumería.",
                    'imagen' => 'productos/default.jpg',
                    'categoria_id' => $subcategorias[$subIdx]->id,
                    'marca_id' => $marcas[$marcaIdx]->id,
                    'destacado' => $destacado,
                    'activo' => $activo,
                ]
            );
            $productos->push($prod);
        }

        // 30 Comentarios entre aprobados y pendientes
        if (Comentario::count() === 0) {
            $textos = [
                'Muy buena calidad y rápida entrega en sucursal.',
                'Me resultó excelente desde la primera semana de uso.',
                'Cumple con lo esperado, textura agradable y sin irritación.',
                'Buen precio en comparación con otras farmacias de la zona.',
                'Lo recomiendo, muy fácil de aplicar y rinde bastante.',
                'Aprobado por mi dermatólogo, volvería a comprarlo.',
            ];

            for ($i = 0; $i < 30; $i++) {
                $producto = $productos[$i % $productos->count()];
                Comentario::create([
                    'producto_id' => $producto->id,
                    'email' => "cliente" . ($i + 1) . "@cityfarmac.com",
                    'comentario' => $textos[$i % count($textos)],
                    'ranking' => ($i % 5) + 1,
                    'ip' => '192.168.1.' . (($i % 250) + 1),
                    'aprobado' => $i < 20, 
                ]);
            }
        }
    }
}
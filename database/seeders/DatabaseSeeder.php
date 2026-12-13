<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Datos ficticios de demostración. Se cargan solo si la base está vacía. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) {
            return;
        }

        $contratista = User::create(['name' => 'Contratista Demo', 'email' => 'contratista@demo.test', 'password' => 'password123', 'rol' => 'contratista', 'telefono' => '900000001']);
        User::create(['name' => 'Trabajador Demo', 'email' => 'trabajador@demo.test', 'password' => 'password123', 'rol' => 'trabajador', 'telefono' => '900000002']);

        $ofertas = [
            ['Ayudante de construcción', 'Apoyo en obra de lunes a sábado. No se requiere experiencia.', 'Construcción', 'El Tambo', 60],
            ['Atención en tienda', 'Atención al cliente y manejo de caja en turno de tarde.', 'Comercio', 'Huancayo', 45],
            ['Ayudante de cocina', 'Apoyo en preparación de almuerzos los fines de semana.', 'Gastronomía', 'Chilca', 50],
        ];

        foreach ($ofertas as [$titulo, $descripcion, $categoria, $distrito, $pago]) {
            $contratista->ofertas()->create(compact('titulo', 'descripcion', 'categoria', 'distrito', 'pago'));
        }
    }
}

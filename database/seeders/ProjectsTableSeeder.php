<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsTableSeeder extends Seeder
{
    public function run(): void
    {
          DB::table('projects')->insert([
            [
                'name'        => 'Sistema de Inventario',
                'description' => 'Desarrollo de un sistema web para la gestión de inventario.'
            ],
            [
                'name'        => 'Aplicación Móvil de Ventas',
                'description' => 'App multiplataforma para gestión de pedidos y ventas.'
            ],
            [
                'name'        => 'Plataforma E-Learning',
                'description' => 'Plataforma para cursos en línea con integración de pagos.'
            ]
        ]);
    }
}

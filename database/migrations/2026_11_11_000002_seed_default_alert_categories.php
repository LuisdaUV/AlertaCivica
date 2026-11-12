<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $categories = [
            ['name' => 'Infraestructura vial', 'description' => 'Huecos, vías y andenes en mal estado.'],
            ['name' => 'Alumbrado público', 'description' => 'Luminarias apagadas o dañadas.'],
            ['name' => 'Residuos y aseo', 'description' => 'Basuras, escombros y puntos críticos.'],
            ['name' => 'Espacio público', 'description' => 'Ocupación o deterioro del espacio público.'],
            ['name' => 'Servicios públicos', 'description' => 'Incidentes relacionados con servicios públicos.'],
            ['name' => 'Otro', 'description' => 'Otras situaciones de interés comunitario.'],
        ];

        foreach ($categories as &$category) {
            $category['created_at'] = $now;
            $category['updated_at'] = $now;
        }
        unset($category);

        // Agrega categorías iniciales sin sobrescribir las que ya tenga el proyecto.
        DB::table('categories')->insertOrIgnore($categories);
    }

    public function down(): void
    {
        // Se conservan las categorías para no eliminar información relacionada con reportes.
    }
};

<?php

namespace App\Models;

use Illuminate\Support\Facades\File; 
use Illuminate\Support\Collection;  

class Lugar
{
    /**
     * Obtiene todos los lugares desde el archivo JSON.
     */
    public static function all(): Collection
    {
        $path = storage_path('app/lugares.json');

        if (!File::exists($path)) {
            return collect();
        }

        // Retorna una Colección de Laravel a partir del JSON
        return collect(File::json($path) ?? []);
    }

    /**
     * Busca un lugar por su slug.
     */
    public static function findBySlug(string $slug): ?array
    {
        return static::all()->firstWhere('slug', $slug);
    }
}
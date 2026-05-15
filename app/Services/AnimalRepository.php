<?php

namespace App\Services;

use App\Models\Animal;

class AnimalRepository
{
    /**
     * Crea un nuevo animal en la base de datos.
     */
    public function crear(array $datos): Animal
    {
        return Animal::create([
            'numero_arete'     => $datos['numero_arete'],
            'nombre'           => $datos['nombre'],
            'raza_id'          => $datos['raza_id'],
            'rancho_id'        => $datos['rancho_id'],
            'peso_inicial_kg'  => $datos['peso_inicial_kg'],
            'fecha_nacimiento' => $datos['fecha_nacimiento'],
        ]);
    }

    /**
     * Actualiza la ruta del PDF de registro asociado a un animal.
     */
    public function actualizarRutaPdf(Animal $animal, string $rutaPdf): void
    {
        $animal->update(['ruta_pdf_registro' => $rutaPdf]);
    }
}

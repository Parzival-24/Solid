<?php

namespace App\Contracts;

//INTERFAZ 
interface IEstimadorPesoML
{
    public function estimarPeso(
        array $urlsFotos,
        string $raza,
        int $edadMeses
    ): array;
}

namespace App\Services;

use App\Contracts\IEstimadorPesoML;
use Illuminate\Support\Facades\Http;
use App\Models\Animal;
use App\Models\RegistroPeso;

// IMPLEMENTACIÓN CONCRETA 
class EstimadorPesoMLService implements IEstimadorPesoML
{
    private string $mlServiceUrl = 'http://localhost:5000';

    public function estimarPeso(
        array $urlsFotos,
        string $raza,
        int $edadMeses
    ): array {

        $respuesta = Http::timeout(30)->post(
            $this->mlServiceUrl . '/estimate',
            [
                'image_urls' => $urlsFotos,
                'breed' => $raza,
                'age_months' => $edadMeses,
            ]
        );

        if (!$respuesta->successful()) {
            throw new \RuntimeException(
                'El servicio ML no respondió correctamente.'
            );
        }

        return $respuesta->json();
    }
}

//  SERVICIO DE ALTO NIVEL 
class EstimadorPesoService
{
    private IEstimadorPesoML $estimadorML;

    public function __construct(
        IEstimadorPesoML $estimadorML
    ) {
        $this->estimadorML = $estimadorML;
    }

    public function estimar(
        int $animalId,
        array $urlsFotos
    ): RegistroPeso {

        if (empty($urlsFotos)) {
            throw new \InvalidArgumentException(
                'Se requiere al menos una fotografía.'
            );
        }

        if (count($urlsFotos) > 5) {
            throw new \InvalidArgumentException(
                'Máximo 5 fotografías por sesión.'
            );
        }

        $animal = Animal::findOrFail($animalId);

        $datos = $this->estimadorML->estimarPeso(
            $urlsFotos,
            $animal->raza->nombre,
            $animal->calcularEdadEnMeses()
        );

        return RegistroPeso::create([
            'animal_id' => $animalId,
            'peso_kg' => $datos['estimated_weight_kg'],
            'confianza_porcentaje' => $datos['confidence'] * 100,
            'metodo_estimacion' => 'yolov8',
            'fecha' => now(),
        ]);
    }
}
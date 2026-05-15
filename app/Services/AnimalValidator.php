<?php

namespace App\Services;

class AnimalValidator
{
    /**
     * Valida los datos de registro de un animal.
     * @throws \InvalidArgumentException si los datos son inválidos.
     */
    public function validar(array $datos): void
    {
        if (empty($datos['numero_arete'])) {
            throw new \InvalidArgumentException('El arete es obligatorio.');
        }

        if (!isset($datos['peso_inicial_kg']) || $datos['peso_inicial_kg'] <= 0) {
            throw new \InvalidArgumentException('El peso inicial debe ser positivo.');
        }
    }
}

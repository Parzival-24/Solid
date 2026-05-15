<?php

namespace App\Contracts;

use App\Domain\Animal;
use App\Domain\RegistroPeso;

// Interface SOLO de lectura 
interface IAnimalReader
{
    public function buscarPorArete(string $arete): ?Animal;

    public function listarPorRancho(int $ranchoId): array;

    public function obtenerHistorialPeso(int $animalId): array;

    public function calcularEstadisticasRancho(int $ranchoId): array;
}

// Interface SOLO de escritura 
interface IAnimalWriter
{
    public function crear(array $datos): Animal;

    public function actualizar(int $id, array $datos): Animal;

    public function eliminar(int $id): void;
8
    public function agregarRegistroPeso(
        int $animalId,
        RegistroPeso $registro
    ): void;

    public function asignarFotografia(
        int $registroId,
        string $urlFoto
    ): void;
}

//  Clase de solo lectura
class ReportadorSoloLectura implements IAnimalReader
{
    public function buscarPorArete(string $arete): ?Animal
    {
        return null;
    }

    public function listarPorRancho(int $ranchoId): array
    {
        return [];
    }

    public function obtenerHistorialPeso(int $animalId): array
    {
        return [];
    }

    public function calcularEstadisticasRancho(int $ranchoId): array
    {
        return [];
    }
}
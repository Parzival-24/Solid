<?php

namespace App\Contracts;

interface GeneradorReporte
{
    /**
     * Genera el reporte para el rancho indicado.
     *
     * @param int $ranchoId
     * @return array Datos del reporte.
     */
    public function generar(int $ranchoId): array;

    /**
     * Identificador único del tipo de reporte (ej: 'progreso_peso').
     */
    public function tipo(): string;
}

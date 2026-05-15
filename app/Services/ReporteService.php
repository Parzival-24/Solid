<?php

namespace App\Services;

use App\Contracts\GeneradorReporte;

class ReporteService
{
    /** @var array<string, GeneradorReporte> */
    private array $generadores = [];

    /**
     * Recibe la lista de generadores disponibles y los indexa por tipo.
     *
     * @param iterable<GeneradorReporte> $generadores
     */
    public function __construct(iterable $generadores)
    {
        foreach ($generadores as $generador) {
            $this->generadores[$generador->tipo()] = $generador;
        }
    }

    /**
     * Genera el reporte solicitado delegando al generador correspondiente.
     * Esta clase YA NO necesita modificarse al agregar nuevos tipos.
     */
    public function generar(string $tipo, int $ranchoId): array
    {
        if (!isset($this->generadores[$tipo])) {
            throw new \InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }

        return $this->generadores[$tipo]->generar($ranchoId);
    }
}

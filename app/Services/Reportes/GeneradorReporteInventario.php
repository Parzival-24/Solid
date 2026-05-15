<?php

namespace App\Services\Reportes;

use App\Contracts\GeneradorReporte;
use App\Models\Animal;

class GeneradorReporteInventario implements GeneradorReporte
{
    public function tipo(): string
    {
        return 'inventario';
    }

    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->select('nombre', 'numero_arete', 'raza_id', 'sexo')
            ->get()
            ->toArray();
    }
}

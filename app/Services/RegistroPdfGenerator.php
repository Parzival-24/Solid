<?php

namespace App\Services;

use App\Models\Animal;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistroPdfGenerator
{
    /**
     * Genera el PDF de registro del animal y devuelve la ruta relativa.
     */
    public function generar(Animal $animal): string
    {
        $propietario = DB::table('propietarios')
            ->where('rancho_id', $animal->rancho_id)
            ->first();

        $pdf = Pdf::loadView('reportes.registro_animal', [
            'animal'      => $animal,
            'propietario' => $propietario,
            'fecha'       => now()->format('d/m/Y H:i'),
        ]);

        $rutaPdf = 'registros/' . $animal->numero_arete . '_' . now()->timestamp . '.pdf';
        $pdf->save(storage_path('app/public/' . $rutaPdf));

        return $rutaPdf;
    }
}

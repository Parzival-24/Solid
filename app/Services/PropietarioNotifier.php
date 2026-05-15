<?php

namespace App\Services;

use App\Models\Animal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PropietarioNotifier
{
    /**
     * Notifica al propietario del rancho que un nuevo animal fue registrado.
     */
    public function notificarRegistro(Animal $animal): void
    {
        $propietario = DB::table('propietarios')
            ->where('rancho_id', $animal->rancho_id)
            ->first();

        if (!$propietario) {
            return;
        }

        $cuerpoEmail = $this->construirCuerpoEmail($animal);

        Mail::raw($cuerpoEmail, function ($message) use ($propietario) {
            $message->to($propietario->email)
                    ->subject('BovWeight CR — Nuevo animal registrado');
        });
    }

    private function construirCuerpoEmail(Animal $animal): string
    {
        return '<h1>Registro exitoso</h1>'
             . '<p>Animal: ' . $animal->nombre . '</p>'
             . '<p>Arete: ' . $animal->numero_arete . '</p>'
             . '<p>Peso inicial: ' . $animal->peso_inicial_kg . ' kg</p>';
    }
}

<?php

namespace App\Exceptions;

class AnimalSinPesoInicialException extends \DomainException
{
    public function __construct(string $numeroArete)
    {
        parent::__construct(
            "El animal con arete '{$numeroArete}' no tiene peso inicial registrado. "
            . 'Registre el peso inicial antes de agregar registros de seguimiento.'
        );
    }
}

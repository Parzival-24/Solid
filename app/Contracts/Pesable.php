<?php

// LSP: cualquier clase que implemente Pesable garantiza que agregarRegistroPeso()
// funciona correctamente. El código cliente depende de esta interfaz, no de Animal
// concreto, eliminando la necesidad de instanceof.

namespace App\Contracts;

use App\Domain\RegistroPeso;

interface Pesable
{
    /**
     * Agrega un registro de peso al animal.
     *
     * Precondición: el animal debe tener un peso inicial registrado
     *   (peso_inicial_kg > 0). Si no se cumple, lanza AnimalSinPesoInicialException.
     * Postcondición: el registro queda asociado al animal y persiste.
     *
     * @throws \App\Exceptions\AnimalSinPesoInicialException si no hay peso inicial.
     */
    public function agregarRegistroPeso(RegistroPeso $registro): void;

    /**
     * Calcula la ganancia diaria promedio de peso en kg.
     *
     * Postcondición: retorna float si existen al menos 2 registros de peso,
     *   null si hay menos de 2 registros (insuficiente para calcular).
     */
    public function calcularGananciaDiariaPromedio(): ?float;
}

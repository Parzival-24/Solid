<?php

// LSP: toda clase que implemente esta interfaz garantiza retornar un ICC
// en el rango válido 1.0–9.0. El contrato es explícito y verificable,
// sin valores centinela como -1 que rompan al código cliente.

namespace App\Contracts;

interface EvaluableCondicionCorporal
{
    /**
     * Calcula el Índice de Condición Corporal (ICC) del animal.
     *
     * Postcondición: el valor retornado está en el rango cerrado [1.0, 9.0].
     *
     * @return float ICC en rango [1.0, 9.0].
     */
    public function calcularIndiceCondicionCorporal(): float;
}

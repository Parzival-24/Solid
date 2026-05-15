<?php

namespace App\Services;

use App\Models\Animal;

class AnimalService
{
    public function __construct(
        private AnimalValidator $validator,
        private AnimalRepository $repository,
        private PropietarioNotifier $notifier,
        private RegistroPdfGenerator $pdfGenerator,
    ) {}

    /**
     * Coordina el registro completo de un animal:
     * valida, persiste, notifica al propietario y genera el PDF.
     */
    public function registrar(array $datos): Animal
    {
        $this->validator->validar($datos);

        $animal = $this->repository->crear($datos);

        $this->notifier->notificarRegistro($animal);

        $rutaPdf = $this->pdfGenerator->generar($animal);
        $this->repository->actualizarRutaPdf($animal, $rutaPdf);

        return $animal;
    }
}

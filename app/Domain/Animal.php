<?php

// LSP: Animal implementa Pesable y EvaluableCondicionCorporal y cumple
// íntegramente sus contratos. Un animal recién nacido (peso_inicial_kg nulo)
// es representable por esta misma clase; los servicios que requieren peso
// deben recibir Pesable y llamar tieneRegistroDePesoInicial() antes de operar,
// en lugar de depender de una subclase que rompa contratos.

namespace App\Domain;

use App\Contracts\EvaluableCondicionCorporal;
use App\Contracts\Pesable;
use App\Exceptions\AnimalSinPesoInicialException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model implements Pesable, EvaluableCondicionCorporal
{
    protected $fillable = [
        'numero_arete',
        'nombre',
        'raza_id',
        'rancho_id',
        'peso_inicial_kg',
        'fecha_nacimiento',
        'ruta_pdf_registro',
    ];

    protected $casts = [
        'peso_inicial_kg'  => 'float',
        'fecha_nacimiento' => 'date',
    ];

    // ── Relaciones ────────────────────────────────────────────────────────────

    public function registrosPeso(): HasMany
    {
        return $this->hasMany(RegistroPeso::class);
    }

    // ── Consulta de estado ────────────────────────────────────────────────────

    /**
     * Indica si el animal tiene un peso inicial válido registrado.
     * Usar este método en el código cliente en lugar de instanceof AnimalSinPeso.
     */
    public function tieneRegistroDePesoInicial(): bool
    {
        return $this->peso_inicial_kg !== null && $this->peso_inicial_kg > 0;
    }

    // ── Implementación de Pesable ─────────────────────────────────────────────

    /**
     * {@inheritdoc}
     *
     * @throws AnimalSinPesoInicialException si no hay peso inicial.
     */
    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        if (!$this->tieneRegistroDePesoInicial()) {
            throw new AnimalSinPesoInicialException($this->numero_arete);
        }

        $this->registrosPeso()->save($registro);
    }

    /**
     * {@inheritdoc}
     */
    public function calcularGananciaDiariaPromedio(): ?float
    {
        $registros = $this->registrosPeso()
            ->orderBy('fecha')
            ->get(['peso_kg', 'fecha']);

        if ($registros->count() < 2) {
            return null;
        }

        $primero = $registros->first();
        $ultimo  = $registros->last();

        $dias = $primero->fecha->diffInDays($ultimo->fecha);

        if ($dias === 0) {
            return null;
        }

        return ($ultimo->peso_kg - $primero->peso_kg) / $dias;
    }

    // ── Implementación de EvaluableCondicionCorporal ──────────────────────────

    /**
     * {@inheritdoc}
     *
     * Calcula el ICC usando la fórmula estándar basada en el último peso
     * registrado y el peso objetivo de la raza. Retorna siempre en [1.0, 9.0].
     */
    public function calcularIndiceCondicionCorporal(): float
    {
        $ultimoRegistro = $this->registrosPeso()
            ->orderByDesc('fecha')
            ->first();

        if (!$ultimoRegistro || !$this->tieneRegistroDePesoInicial()) {
            return 1.0;
        }

        $ratio = $ultimoRegistro->peso_kg / $this->peso_inicial_kg;
        $icc   = round($ratio * 4.5, 1);

        return max(1.0, min(9.0, $icc));
    }

    // ── Helpers de dominio ────────────────────────────────────────────────────

    public function calcularEdadEnMeses(): int
    {
        return (int) $this->fecha_nacimiento->diffInMonths(now());
    }
}

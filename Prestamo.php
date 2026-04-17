<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prestamo extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'monto',
        'meses',
        'interes',
        'tipo_interes',
        'fecha_inicio',
        'dia_pago',
        'monto_total_a_pagar',
        'saldo_pendiente',
        'cuota_sugerida',
        'fecha_vencimiento',
        'tasa_mora',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
        'monto' => 'decimal:2',
        'interes' => 'decimal:2',
        'monto_total_a_pagar' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'cuota_sugerida' => 'decimal:2',
        'tasa_mora' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    // Calcular el monto total a pagar (capital + intereses)
    public static function calcularMontoTotal(float $monto, float $interes, string $tipoInteres = 'simple'): float
    {
        if ($tipoInteres === 'simple') {
            return $monto + ($monto * ($interes / 100));
        }
        // Aquí puedes agregar lógica para interés compuesto si lo necesitan
        return $monto + ($monto * ($interes / 100));
    }

    // Calcular cuota sugerida mensual
    public static function calcularCuotaSugerida(float $montoTotal, int $meses): float
    {
        return $meses > 0 ? $montoTotal / $meses : 0;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prestamo) {
            // Calcular automáticamente al crear
            $prestamo->monto_total_a_pagar = self::calcularMontoTotal(
                $prestamo->monto,
                $prestamo->interes,
                $prestamo->tipo_interes ?? 'simple'
            );
            $prestamo->cuota_sugerida = self::calcularCuotaSugerida(
                $prestamo->monto_total_a_pagar,
                $prestamo->meses
            );
            $prestamo->saldo_pendiente = $prestamo->monto_total_a_pagar;
            
            // Calcular fecha de vencimiento
            if ($prestamo->fecha_inicio && $prestamo->meses) {
                $prestamo->fecha_vencimiento = $prestamo->fecha_inicio->addMonths($prestamo->meses);
            }
        });
    }
}

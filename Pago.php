<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'prestamo_id',
        'cantidad',
        'fecha_pago',
        'tipo_pago',
        'metodo_pago',
        'aplicado_a_capital',
        'aplicado_a_interes',
        'nota',
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
        'cantidad' => 'decimal:2',
        'aplicado_a_capital' => 'decimal:2',
        'aplicado_a_interes' => 'decimal:2',
    ];

    public function prestamo(): BelongsTo
    {
        return $this->belongsTo(Prestamo::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($pago) {
            // Actualizar saldo pendiente del préstamo
            $prestamo = $pago->prestamo;
            $prestamo->saldo_pendiente -= $pago->cantidad;
            
            // Si el saldo es 0 o negativo, marcar como pagado
            if ($prestamo->saldo_pendiente <= 0) {
                $prestamo->estado = 'pagado';
                $prestamo->saldo_pendiente = 0;
            }
            
            $prestamo->save();
        });
    }
}

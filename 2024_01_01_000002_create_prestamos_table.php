<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->decimal('monto', 10, 2); // Capital prestado
            $table->integer('meses'); // Plazo en meses
            $table->decimal('interes', 5, 2); // Porcentaje de interés
            $table->enum('tipo_interes', ['simple', 'compuesto'])->default('simple');
            $table->date('fecha_inicio');
            $table->integer('dia_pago')->default(1)->comment('Día del mes para pagar (1-31)');
            $table->decimal('monto_total_a_pagar', 10, 2); // Monto + intereses
            $table->decimal('saldo_pendiente', 10, 2); // Se actualiza con cada pago
            $table->decimal('cuota_sugerida', 10, 2); // Cuota mensual sugerida
            $table->date('fecha_vencimiento')->nullable();
            $table->decimal('tasa_mora', 5, 2)->default(0)->comment('Porcentaje de mora por día');
            $table->enum('estado', ['activo', 'pagado', 'vencido', 'cancelado'])->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestamo_id')->constrained('prestamos')->onDelete('cascade');
            $table->decimal('cantidad', 10, 2);
            $table->timestamp('fecha_pago')->useCurrent();
            $table->enum('tipo_pago', ['cuota_regular', 'abono_capital', 'pago_mora', 'anticipo'])->default('cuota_regular');
            $table->enum('metodo_pago', ['efectivo', 'transferencia', 'deposito', 'cheque', 'otro'])->default('efectivo');
            $table->decimal('aplicado_a_capital', 10, 2)->default(0);
            $table->decimal('aplicado_a_interes', 10, 2)->default(0);
            $table->text('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};

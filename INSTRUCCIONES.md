# Sistema de Gestión de Préstamos - Laravel + Filament

## 📋 Instrucciones de Instalación

### 1. Copiar los Modelos

Copia los archivos de modelo a `app/Models/`:

```bash
# Desde el directorio de tu proyecto Laravel
cp Cliente.php app/Models/
cp Prestamo.php app/Models/
cp Pago.php app/Models/
```

### 2. Crear las Migraciones

Copia las migraciones a `database/migrations/`:

```bash
cp 2024_01_01_000001_create_clientes_table.php database/migrations/
cp 2024_01_01_000002_create_prestamos_table.php database/migrations/
cp 2024_01_01_000003_create_pagos_table.php database/migrations/
```

### 3. Ejecutar las Migraciones

```bash
php artisan migrate
```

### 4. Copiar los Resources de Filament

Copia los Resources a `app/Filament/Resources/`:

```bash
cp ClienteResource.php app/Filament/Resources/
cp PrestamoResource.php app/Filament/Resources/
cp PagoResource.php app/Filament/Resources/
```

### 5. Copiar las Páginas de los Resources

```bash
# Crear directorios si no existen
mkdir -p app/Filament/Resources/ClienteResource/Pages
mkdir -p app/Filament/Resources/PrestamoResource/Pages
mkdir -p app/Filament/Resources/PagoResource/Pages

# Copiar páginas de Cliente
cp ClienteResource/Pages/*.php app/Filament/Resources/ClienteResource/Pages/

# Copiar páginas de Prestamo
cp PrestamoResource/Pages/*.php app/Filament/Resources/PrestamoResource/Pages/

# Copiar páginas de Pago
cp PagoResource/Pages/*.php app/Filament/Resources/PagoResource/Pages/
```

### 6. Limpiar caché y optimizar

```bash
php artisan optimize:clear
```

### 7. Acceder al panel

```bash
php artisan serve
```

Navega a: `http://localhost:8000/admin`

---

## 🎯 Características Implementadas

### ✅ Modelo Cliente
- Nombre, teléfono, domicilio
- Identificación (RFC/INE)
- Referencias personales (JSON)
- Estado (activo, inactivo, moroso)
- Calificación (1-10)

### ✅ Modelo Préstamo
- Relación con cliente
- Monto, meses, interés
- Tipo de interés (simple/compuesto)
- **Cálculo automático** de:
  - Monto total a pagar
  - Cuota sugerida mensual
  - Fecha de vencimiento
- Saldo pendiente (se actualiza automáticamente con cada pago)
- Día de pago preferido
- Tasa de mora
- Estados: activo, pagado, vencido, cancelado

### ✅ Modelo Pago
- Relación con préstamo
- Cantidad pagada
- Fecha y hora de pago
- Tipo de pago (cuota regular, abono a capital, mora, anticipo)
- Método de pago (efectivo, transferencia, etc.)
- Distribución opcional (capital e interés)
- Notas/observaciones
- **Actualización automática** del saldo pendiente del préstamo

---

## 🚀 Funcionalidades Principales

### En el formulario de Préstamo:
1. **Cálculos en tiempo real**: Al cambiar monto, interés o meses, se calculan automáticamente:
   - Total a pagar
   - Cuota mensual sugerida

2. **Creación rápida de cliente**: Si el cliente no existe, puedes crearlo directamente desde el formulario de préstamo

3. **Estados automáticos**: Cuando el saldo llega a 0, el préstamo se marca como "pagado"

### En el formulario de Pago:
1. **Selector inteligente**: Muestra solo préstamos activos con su saldo pendiente
2. **Sugerencia de cuota**: Al seleccionar un préstamo, sugiere la cuota mensual
3. **Validación**: No permite pagos mayores al saldo pendiente
4. **Actualización automática**: El saldo del préstamo se actualiza al crear un pago

### En las tablas:
- **Búsqueda**: Por nombre de cliente, teléfono, etc.
- **Filtros**: Por estado, cliente, tipo de pago, fechas
- **Badges de colores**: Visualización rápida de estados
- **Contadores**: Cantidad de préstamos por cliente, pagos por préstamo
- **Ordenamiento**: Por cualquier columna

---

## 📊 Próximas Mejoras Sugeridas

Para la siguiente iteración podrías agregar:

1. **Dashboard con estadísticas**:
   - Total prestado vs recuperado
   - Clientes con mora
   - Pagos pendientes esta semana

2. **Tabla de amortización**:
   - Calendario de pagos esperados
   - Marcar como pagados automáticamente

3. **Notificaciones**:
   - Recordatorios de pago
   - Alertas de mora

4. **Reportes**:
   - Exportar a Excel
   - Estado de cartera
   - Historial por cliente

5. **Permisos y usuarios**:
   - Roles (administrador, cobrador)
   - Auditoría de cambios

---

## 🐛 Solución de Problemas

### Error: "Class not found"
```bash
composer dump-autoload
php artisan optimize:clear
```

### Error en migraciones
```bash
php artisan migrate:fresh
```
**⚠️ Cuidado**: Esto borrará todos los datos

### Errores de permisos
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 📝 Notas Importantes

1. **Saldo pendiente**: Se actualiza automáticamente en el modelo `Prestamo` usando eventos de Eloquent

2. **Cálculos**: Los métodos estáticos en el modelo `Prestamo` permiten reutilizar la lógica de cálculo

3. **Validación de negocio**: Está en los modelos (usando `boot()`), no en los controladores

4. **Filament**: Usa componentes reactivos (`live()`) para actualizar campos en tiempo real

---

¡Todo listo para empezar a usar el sistema! 🎉

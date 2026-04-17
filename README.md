# 💰 Sistema de Gestión de Préstamos

Sistema administrativo completo para gestionar clientes, préstamos y pagos, construido con **Laravel** y **Filament**.

---

## 📁 Estructura de Archivos Generados

```
├── Modelos (app/Models/)
│   ├── Cliente.php
│   ├── Prestamo.php
│   └── Pago.php
│
├── Migraciones (database/migrations/)
│   ├── 2024_01_01_000001_create_clientes_table.php
│   ├── 2024_01_01_000002_create_prestamos_table.php
│   └── 2024_01_01_000003_create_pagos_table.php
│
├── Resources de Filament (app/Filament/Resources/)
│   ├── ClienteResource.php
│   │   └── Pages/
│   │       ├── ListClientes.php
│   │       ├── CreateCliente.php
│   │       ├── EditCliente.php
│   │       └── ViewCliente.php
│   │
│   ├── PrestamoResource.php
│   │   └── Pages/
│   │       ├── ListPrestamos.php
│   │       ├── CreatePrestamo.php
│   │       ├── EditPrestamo.php
│   │       └── ViewPrestamo.php
│   │
│   └── PagoResource.php
│       └── Pages/
│           ├── ListPagos.php
│           ├── CreatePago.php
│           ├── EditPago.php
│           └── ViewPago.php
│
└── Utilidades
    ├── INSTRUCCIONES.md  ← Guía detallada de instalación
    ├── instalar.sh       ← Script de instalación automática
    └── README.md         ← Este archivo
```

---

## 🚀 Instalación Rápida

### Opción 1: Script Automático (Recomendado)

```bash
# 1. Copia todos los archivos a la raíz de tu proyecto Laravel

# 2. Ejecuta el instalador
bash instalar.sh
```

### Opción 2: Manual

Sigue las instrucciones detalladas en `INSTRUCCIONES.md`

---

## ✨ Características Principales

### 👥 Gestión de Clientes
- ✅ Información completa (nombre, teléfono, domicilio, identificación)
- ✅ Referencias personales ilimitadas
- ✅ Sistema de calificación (1-10)
- ✅ Estados: activo, inactivo, moroso
- ✅ Vista del historial de préstamos

### 💵 Gestión de Préstamos
- ✅ **Cálculo automático** de totales y cuotas
- ✅ Configuración flexible de intereses (simple/compuesto)
- ✅ Seguimiento de saldo pendiente en tiempo real
- ✅ Configuración de día de pago preferido
- ✅ Tasa de mora configurable
- ✅ Estados: activo, pagado, vencido, cancelado
- ✅ Vista previa de cálculos antes de guardar

### 💳 Gestión de Pagos
- ✅ Registro detallado de cada pago
- ✅ Múltiples métodos de pago
- ✅ Tipos de pago: cuota regular, abono a capital, mora, anticipo
- ✅ **Actualización automática** del saldo del préstamo
- ✅ Notas y observaciones
- ✅ Distribución opcional entre capital e interés
- ✅ Filtros por fecha, tipo y método

---

## 🎯 Flujo de Trabajo

```
1. Crear Cliente
   └── Registrar información y referencias
   
2. Crear Préstamo
   └── Seleccionar cliente
   └── Configurar monto, plazo e interés
   └── El sistema calcula automáticamente:
       • Total a pagar
       • Cuota mensual
       • Fecha de vencimiento
   
3. Registrar Pagos
   └── Seleccionar préstamo activo
   └── Registrar cantidad y método
   └── El sistema actualiza automáticamente:
       • Saldo pendiente
       • Estado del préstamo (si se paga completo)
```

---

## 🔧 Lógica de Negocio Implementada

### Cálculos Automáticos

#### Al crear un Préstamo:
```php
// Se calcula automáticamente:
- monto_total_a_pagar = monto + (monto × interés%)
- cuota_sugerida = monto_total_a_pagar / meses
- saldo_pendiente = monto_total_a_pagar
- fecha_vencimiento = fecha_inicio + meses
```

#### Al registrar un Pago:
```php
// Se actualiza automáticamente:
- saldo_pendiente del préstamo -= cantidad del pago
- Si saldo_pendiente <= 0:
    • estado = 'pagado'
    • saldo_pendiente = 0
```

### Relaciones de Base de Datos

```
Cliente (1) ──────── (N) Préstamo (1) ──────── (N) Pago
           hasMany              hasMany
```

---

## 📊 Ejemplos de Uso

### Caso 1: Préstamo Simple
```
Cliente: Juan Pérez
Monto: $10,000
Plazo: 12 meses
Interés: 10% simple
Tasa de mora: 0.5% diario

→ Total a pagar: $11,000
→ Cuota mensual sugerida: $916.67
→ Vencimiento: 12 meses después
```

### Caso 2: Registro de Pagos
```
Préstamo #5 (Juan Pérez)
Saldo pendiente: $11,000

Pago 1: $1,000 (efectivo)
→ Nuevo saldo: $10,000

Pago 2: $10,000 (transferencia)
→ Nuevo saldo: $0
→ Estado cambia a "pagado" automáticamente
```

---

## 🎨 Interfaz de Usuario

### Características de Filament incluidas:

- ✅ **CRUD completo** para los 3 modelos
- ✅ **Búsqueda** en tiempo real
- ✅ **Filtros** avanzados
- ✅ **Badges de colores** para estados
- ✅ **Contadores** de relaciones
- ✅ **Formularios reactivos** (cálculos en vivo)
- ✅ **Validaciones** de negocio
- ✅ **Notificaciones** de éxito/error
- ✅ **Acciones en masa** (bulk actions)
- ✅ **Ordenamiento** por columnas
- ✅ **Paginación** automática

---

## 🔮 Próximas Funcionalidades (Sugerencias)

- [ ] Dashboard con KPIs y gráficas
- [ ] Tabla de amortización automática
- [ ] Recordatorios de pago (email/SMS)
- [ ] Cálculo automático de mora
- [ ] Reportes en PDF/Excel
- [ ] Sistema de roles y permisos
- [ ] Auditoría de cambios
- [ ] API REST
- [ ] Impresión de recibos
- [ ] Estadísticas por cliente

---

## 📝 Campos Completos por Modelo

### Cliente
```php
- nombre (string, requerido)
- telefono (string, requerido)
- domicilio (text, opcional)
- identificacion (string, opcional) // RFC/INE
- referencias_personales (json, opcional)
- estado (enum: activo/inactivo/moroso)
- calificacion (integer 1-10)
```

### Préstamo
```php
- cliente_id (relación)
- monto (decimal, requerido)
- meses (integer, requerido)
- interes (decimal, requerido)
- tipo_interes (enum: simple/compuesto)
- fecha_inicio (date, requerido)
- dia_pago (integer 1-31)
- monto_total_a_pagar (decimal, calculado)
- saldo_pendiente (decimal, auto-actualizable)
- cuota_sugerida (decimal, calculado)
- fecha_vencimiento (date, calculado)
- tasa_mora (decimal)
- estado (enum: activo/pagado/vencido/cancelado)
```

### Pago
```php
- prestamo_id (relación)
- cantidad (decimal, requerido)
- fecha_pago (datetime, requerido)
- tipo_pago (enum: cuota_regular/abono_capital/pago_mora/anticipo)
- metodo_pago (enum: efectivo/transferencia/deposito/cheque/otro)
- aplicado_a_capital (decimal, opcional)
- aplicado_a_interes (decimal, opcional)
- nota (text, opcional)
```

---

## 💡 Tips de Uso

1. **Antes de crear un préstamo**, verifica que el cliente no tenga préstamos en mora
2. **Los cálculos** se actualizan en tiempo real en el formulario
3. **Los estados** cambian automáticamente según las condiciones del negocio
4. **Usa los filtros** para encontrar rápidamente préstamos activos o clientes morosos
5. **Las referencias personales** se guardan en formato JSON, puedes agregar todas las que necesites

---

## 🐛 Troubleshooting

### "Class not found"
```bash
composer dump-autoload
php artisan optimize:clear
```

### "Table not found"
```bash
php artisan migrate
```

### Caché de Filament
```bash
php artisan filament:optimize-clear
```

---

## 📞 Soporte

Para dudas o sugerencias sobre este sistema, revisa:
- `INSTRUCCIONES.md` - Instalación detallada
- Modelos PHP - Lógica de negocio documentada
- Resources de Filament - Configuración de formularios y tablas

---

## 🎉 ¡Listo para usar!

El sistema está completamente funcional y listo para producción. Solo necesitas:
1. Instalar los archivos
2. Ejecutar las migraciones
3. ¡Empezar a gestionar préstamos!

**Creado con ❤️ para ayudar a tu amigo con su emprendimiento**

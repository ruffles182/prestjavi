#!/bin/bash

# Script de instalación del Sistema de Gestión de Préstamos
# Para Laravel + Filament

echo "╔════════════════════════════════════════════════════════════╗"
echo "║   Sistema de Gestión de Préstamos - Instalador            ║"
echo "║   Laravel + Filament                                       ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Verificar que estamos en un proyecto Laravel
if [ ! -f "artisan" ]; then
    echo "❌ Error: No se detectó un proyecto Laravel en este directorio"
    echo "   Por favor ejecuta este script desde la raíz de tu proyecto Laravel"
    exit 1
fi

echo "📋 Verificando estructura de directorios..."

# Crear directorios si no existen
mkdir -p app/Models
mkdir -p database/migrations
mkdir -p app/Filament/Resources/ClienteResource/Pages
mkdir -p app/Filament/Resources/PrestamoResource/Pages
mkdir -p app/Filament/Resources/PagoResource/Pages

echo "✓ Directorios verificados"
echo ""

# Función para copiar archivos
copiar_archivo() {
    local origen=$1
    local destino=$2
    
    if [ -f "$origen" ]; then
        cp "$origen" "$destino"
        echo "  ✓ Copiado: $(basename $destino)"
    else
        echo "  ⚠ No encontrado: $origen"
    fi
}

echo "📦 Copiando Modelos..."
copiar_archivo "Cliente.php" "app/Models/Cliente.php"
copiar_archivo "Prestamo.php" "app/Models/Prestamo.php"
copiar_archivo "Pago.php" "app/Models/Pago.php"
echo ""

echo "📦 Copiando Migraciones..."
copiar_archivo "2024_01_01_000001_create_clientes_table.php" "database/migrations/2024_01_01_000001_create_clientes_table.php"
copiar_archivo "2024_01_01_000002_create_prestamos_table.php" "database/migrations/2024_01_01_000002_create_prestamos_table.php"
copiar_archivo "2024_01_01_000003_create_pagos_table.php" "database/migrations/2024_01_01_000003_create_pagos_table.php"
echo ""

echo "📦 Copiando Resources de Filament..."
copiar_archivo "ClienteResource.php" "app/Filament/Resources/ClienteResource.php"
copiar_archivo "PrestamoResource.php" "app/Filament/Resources/PrestamoResource.php"
copiar_archivo "PagoResource.php" "app/Filament/Resources/PagoResource.php"
echo ""

echo "📦 Copiando Páginas de Cliente..."
copiar_archivo "ClienteResource/Pages/ListClientes.php" "app/Filament/Resources/ClienteResource/Pages/ListClientes.php"
copiar_archivo "ClienteResource/Pages/CreateCliente.php" "app/Filament/Resources/ClienteResource/Pages/CreateCliente.php"
copiar_archivo "ClienteResource/Pages/EditCliente.php" "app/Filament/Resources/ClienteResource/Pages/EditCliente.php"
copiar_archivo "ClienteResource/Pages/ViewCliente.php" "app/Filament/Resources/ClienteResource/Pages/ViewCliente.php"
echo ""

echo "📦 Copiando Páginas de Préstamo..."
copiar_archivo "PrestamoResource/Pages/ListPrestamos.php" "app/Filament/Resources/PrestamoResource/Pages/ListPrestamos.php"
copiar_archivo "PrestamoResource/Pages/CreatePrestamo.php" "app/Filament/Resources/PrestamoResource/Pages/CreatePrestamo.php"
copiar_archivo "PrestamoResource/Pages/EditPrestamo.php" "app/Filament/Resources/PrestamoResource/Pages/EditPrestamo.php"
copiar_archivo "PrestamoResource/Pages/ViewPrestamo.php" "app/Filament/Resources/PrestamoResource/Pages/ViewPrestamo.php"
echo ""

echo "📦 Copiando Páginas de Pago..."
copiar_archivo "PagoResource/Pages/ListPagos.php" "app/Filament/Resources/PagoResource/Pages/ListPagos.php"
copiar_archivo "PagoResource/Pages/CreatePago.php" "app/Filament/Resources/PagoResource/Pages/CreatePago.php"
copiar_archivo "PagoResource/Pages/EditPago.php" "app/Filament/Resources/PagoResource/Pages/EditPago.php"
copiar_archivo "PagoResource/Pages/ViewPago.php" "app/Filament/Resources/PagoResource/Pages/ViewPago.php"
echo ""

echo "🔄 Limpiando caché..."
php artisan optimize:clear > /dev/null 2>&1
echo "✓ Caché limpiada"
echo ""

echo "🗄️  ¿Deseas ejecutar las migraciones ahora? (s/n)"
read -r respuesta

if [ "$respuesta" = "s" ] || [ "$respuesta" = "S" ]; then
    echo "Ejecutando migraciones..."
    php artisan migrate
    echo ""
fi

echo "╔════════════════════════════════════════════════════════════╗"
echo "║                  ✅ INSTALACIÓN COMPLETA                   ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""
echo "🎉 El sistema ha sido instalado correctamente"
echo ""
echo "📍 Próximos pasos:"
echo "   1. Ejecuta: php artisan serve"
echo "   2. Visita: http://localhost:8000/admin"
echo "   3. Inicia sesión con tu usuario de Filament"
echo ""
echo "📚 Documentación adicional en: INSTRUCCIONES.md"
echo ""

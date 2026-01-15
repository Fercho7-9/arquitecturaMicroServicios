#!/bin/bash

# Quick Start - Search Service

echo "============================================"
echo "QUICK START - SEARCH SERVICE"
echo "============================================"
echo ""

# Step 1: Install dependencies
echo "📦 Paso 1: Instalando dependencias..."
cd LumenSearchApi
composer install --quiet
echo "✅ Dependencias instaladas"
echo ""

# Step 2: Run migrations (optional)
echo "🗄️  Paso 2: Ejecutando migraciones (opcional)..."
php artisan migrate --quiet 2>/dev/null || true
echo "✅ Migraciones completadas"
echo ""

# Step 3: Start the service
echo "🚀 Paso 3: Iniciando el servicio en puerto 8013..."
echo ""
echo "Para detener el servidor, presiona Ctrl+C"
echo ""
echo "============================================"
echo "Servidor iniciado en: http://localhost:8013"
echo "Gateway disponible en: http://localhost:8000"
echo ""
echo "Prueba estos endpoints:"
echo "  - http://localhost:8000/search?q=test"
echo "  - http://localhost:8000/search/books?q=test"
echo "  - http://localhost:8000/search/authors?q=test"
echo "  - http://localhost:8000/search/suggestions?q=te"
echo "  - http://localhost:8000/search/popular"
echo "============================================"
echo ""

# Start the service
php -S localhost:8013 -t public

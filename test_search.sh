#!/bin/bash

# Test script for Search Service

GATEWAY_URL="http://localhost:8000"
SEARCH_SERVICE_URL="http://localhost:8013"

echo "========================================"
echo "PRUEBAS DEL SERVICIO DE BÚSQUEDA"
echo "========================================"
echo ""

echo "1. Búsqueda general (a través del Gateway)..."
curl "$GATEWAY_URL/search?q=author"
echo ""
echo ""

echo "2. Búsqueda de libros..."
curl "$GATEWAY_URL/search/books?q=test"
echo ""
echo ""

echo "3. Búsqueda de autores..."
curl "$GATEWAY_URL/search/authors?q=test"
echo ""
echo ""

echo "4. Sugerencias (con término corto)..."
curl "$GATEWAY_URL/search/suggestions?q=a"
echo ""
echo ""

echo "5. Sugerencias (con término válido)..."
curl "$GATEWAY_URL/search/suggestions?q=au"
echo ""
echo ""

echo "6. Libros populares..."
curl "$GATEWAY_URL/search/popular?limit=5"
echo ""
echo ""

echo "7. Búsqueda directa al servicio (sin Gateway)..."
curl "$SEARCH_SERVICE_URL/search?q=test"
echo ""
echo ""

echo "========================================"
echo "FIN DE PRUEBAS"
echo "========================================"

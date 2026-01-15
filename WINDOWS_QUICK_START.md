# INSTRUCCIONES PASO A PASO PARA WINDOWS

## Search Service (Servicio #11) - Microservicio de Búsqueda

---

## ✅ Requisitos Previos

- PHP 8.1+ instalado
- Composer instalado
- Git Bash o Terminal (cmd.exe)

---

## 🚀 Inicio Rápido (5 minutos)

### Paso 1: Abrir la Terminal

Abre PowerShell o Command Prompt en:
```
C:\Users\Fernando\Desktop\arquitecturaMicroServicios\
```

### Paso 2: Instalar Dependencias

```bash
cd LumenSearchApi
composer install
```

**Esperado**: Debería completarse sin errores (⏱️ 1-2 minutos)

### Paso 3: Iniciar el Servicio

```bash
php -S localhost:8013 -t public
```

**Esperado**: Debería ver algo como:
```
Development Server
Listening on http://localhost:8013
...
```

### Paso 4: Probar en Otra Terminal

Abre otra terminal PowerShell/CMD y ejecuta:

```bash
# Test 1: Búsqueda General
curl "http://localhost:8000/search?q=test"

# Test 2: Búsqueda de Libros
curl "http://localhost:8000/search/books?q=programming"

# Test 3: Sugerencias
curl "http://localhost:8000/search/suggestions?q=py"

# Test 4: Populares
curl "http://localhost:8000/search/popular?limit=5"
```

---

## 📋 Paso a Paso Detallado

### 1. Verificar PHP instalado

```bash
php -v
```

**Debería retornar**: PHP 8.1 o superior

### 2. Verificar Composer instalado

```bash
composer --version
```

**Debería retornar**: Composer version 2.x.x

### 3. Navegar al directorio

```bash
cd C:\Users\Fernando\Desktop\arquitecturaMicroServicios\LumenSearchApi
```

O simplemente:
```bash
cd LumenSearchApi
```

### 4. Listar archivos para verificar

```bash
ls -la
```

**Debería ver**:
- .env
- composer.json
- app/
- public/
- routes/
- etc.

### 5. Instalar dependencias

```bash
composer install
```

**Primera vez**: Tomará 1-2 minutos  
**Próximas veces**: Será más rápido

### 6. Ejecutar migraciones (opcional)

```bash
php artisan migrate
```

**Nota**: Esto es opcional para el servicio de búsqueda

### 7. Iniciar el servidor

```bash
php -S localhost:8013 -t public
```

**Verás**:
```
Development Server
Listening on http://localhost:8013
Document root is C:\...\LumenSearchApi\public\
```

### 8. Probar en navegador

Abre en tu navegador:
- http://localhost:8013/search?q=test
- http://localhost:8000/search?q=test (a través del Gateway)

---

## 🧪 Ejemplos de Prueba (Windows)

### Usando PowerShell (Recomendado para Windows)

```powershell
# Test 1: Búsqueda general
(Invoke-WebRequest -Uri "http://localhost:8000/search?q=test").Content

# Test 2: Búsqueda de libros
(Invoke-WebRequest -Uri "http://localhost:8000/search/books?q=programming").Content

# Test 3: Sugerencias
(Invoke-WebRequest -Uri "http://localhost:8000/search/suggestions?q=py").Content

# Test 4: Populares
(Invoke-WebRequest -Uri "http://localhost:8000/search/popular?limit=5").Content
```

### Usando Git Bash o Command Prompt

```bash
# Si tienes curl instalado (o instalarlo con: choco install curl)
curl "http://localhost:8000/search?q=test"

# O en navegador
# Simplemente abre: http://localhost:8000/search?q=test
```

### Usando Postman (GUI)

1. Abre Postman
2. Nueva Request
3. Selecciona GET
4. URL: `http://localhost:8000/search?q=test`
5. Click "Send"

---

## 📊 Respuesta Esperada

**Petición**:
```
GET http://localhost:8000/search?q=test
```

**Respuesta (JSON)**:
```json
{
  "data": {
    "books": [
      // Array de libros que coinciden con "test"
    ],
    "authors": [
      // Array de autores que coinciden con "test"
    ]
  }
}
```

---

## 🔍 Solución de Problemas

### Problema 1: "Port 8013 already in use"
```bash
# Cambiar de puerto en la línea de inicio
php -S localhost:8014 -t public
```

### Problema 2: "composer command not found"
```bash
# Windows: usar composer.bat
composer.bat install

# O agregar Composer a PATH del sistema
```

### Problema 3: "PHP command not found"
```bash
# Windows: agregar PHP a PATH del sistema
# O usar la ruta completa
"C:\Program Files\php\php.exe" -S localhost:8013 -t public
```

### Problema 4: "Cannot connect to Gateway"
```bash
# Verificar que Gateway está corriendo
# Gateway debe estar en puerto 8000
# php -S localhost:8000 -t public

# En otra terminal del Gateway
cd LumenGatewayApi
php -S localhost:8000 -t public
```

---

## 📁 Estructura de Carpetas en Windows

```
C:\Users\Fernando\Desktop\
└── arquitecturaMicroServicios\
    ├── LumenAuthorsApi\         (Puerto 8001)
    ├── LumenBooksApi\           (Puerto 8002)
    ├── LumenSearchApi\          (Puerto 8013) ← NUEVO
    ├── LumenGatewayApi\         (Puerto 8000)
    ├── docs\
    └── pipeline\
```

---

## 🎯 Configuración de Puertos

Para el Search Service funcione correctamente, necesita:

| Servicio | Puerto | Estado |
|----------|--------|--------|
| Authors Service | 8001 | Debe estar corriendo |
| Books Service | 8002 | Debe estar corriendo |
| Search Service | 8013 | Acaba de crear |
| Gateway | 8000 | Debe estar corriendo |

---

## 📝 Archivos Importantes en Windows

### .env (Configuración)
```
C:\Users\Fernando\Desktop\arquitecturaMicroServicios\LumenSearchApi\.env
```

### Routes (Rutas)
```
C:\Users\Fernando\Desktop\arquitecturaMicroServicios\LumenSearchApi\routes\web.php
```

### Controller (Controlador)
```
C:\Users\Fernando\Desktop\arquitecturaMicroServicios\LumenSearchApi\app\Http\Controllers\SearchController.php
```

### Services (Servicios)
```
C:\Users\Fernando\Desktop\arquitecturaMicroServicios\LumenSearchApi\app\Services\
```

---

## ✨ Tips para Windows

### 1. Abrir múltiples terminales
```
Abre 3 PowerShell/CMD:
- Terminal 1: Gateway (puerto 8000)
- Terminal 2: Authors Service (puerto 8001)
- Terminal 3: Books Service (puerto 8002)
- Terminal 4: Search Service (puerto 8013) ← NUEVA

Mantén todas corriendo simultáneamente
```

### 2. Crear un batch file para iniciar todo

Crea `start_all_services.bat`:
```batch
@echo off
start "Gateway" cmd /k "cd LumenGatewayApi && php -S localhost:8000 -t public"
start "Authors" cmd /k "cd LumenAuthorsApi && php -S localhost:8001 -t public"
start "Books" cmd /k "cd LumenBooksApi && php -S localhost:8002 -t public"
start "Search" cmd /k "cd LumenSearchApi && php -S localhost:8013 -t public"
```

Ejecutar:
```bash
.\start_all_services.bat
```

### 3. Usar Cmder o Windows Terminal
Windows Terminal (descargable de Microsoft Store) es mejor que cmd.exe

### 4. Alias útiles en PowerShell

En tu perfil de PowerShell (`$PROFILE`):
```powershell
Set-Alias search-start "C:\ruta\al\LumenSearchApi"
```

---

## 🧪 Script de Prueba en Windows

Crea `test_search.ps1`:

```powershell
Write-Host "TEST 1: Búsqueda General"
(Invoke-WebRequest -Uri "http://localhost:8000/search?q=test").Content | ConvertFrom-Json

Write-Host "TEST 2: Búsqueda de Libros"
(Invoke-WebRequest -Uri "http://localhost:8000/search/books?q=programming").Content | ConvertFrom-Json

Write-Host "TEST 3: Sugerencias"
(Invoke-WebRequest -Uri "http://localhost:8000/search/suggestions?q=py").Content | ConvertFrom-Json

Write-Host "TEST 4: Populares"
(Invoke-WebRequest -Uri "http://localhost:8000/search/popular?limit=5").Content | ConvertFrom-Json
```

Ejecutar:
```powershell
.\test_search.ps1
```

---

## 📖 Documentación

Para leer los archivos de documentación en Windows:

```bash
# En PowerShell
Get-Content .\LumenSearchApi\readme.md

# O simplemente abre en editor
notepad .\LumenSearchApi\readme.md

# O en VS Code
code .\LumenSearchApi\readme.md
```

---

## 🎓 Estructura del Proyecto

```
LumenSearchApi\
├── app\
│   ├── Http\Controllers\
│   │   └── SearchController.php      ← 5 endpoints aquí
│   ├── Services\
│   │   ├── SearchService.php         ← Lógica principal
│   │   ├── BookService.php
│   │   ├── AuthorService.php
│   │   └── CategoryService.php
│   ├── Traits\
│   │   ├── ApiResponser.php
│   │   └── ConsumesExternalService.php
│   └── Exceptions\
│       └── Handler.php
├── routes\
│   └── web.php                       ← Rutas HTTP
├── public\
│   └── index.php                     ← Punto de entrada
├── .env                              ← Configuración
├── composer.json                     ← Dependencias
└── readme.md                         ← Documentación
```

---

## ✅ Checklist Final

- [ ] PHP 8.1+ instalado
- [ ] Composer instalado
- [ ] Dependencias instaladas (`composer install`)
- [ ] Services externos corriendo (8001, 8002, 8000)
- [ ] Search Service iniciado (8013)
- [ ] Endpoints probados
- [ ] Documentación leída

---

## 🎉 ¡Listo!

Si llegaste aquí sin errores, tu Search Service está funcionando correctamente.

**Próximos pasos:**
1. Leer `LumenSearchApi\readme.md`
2. Explorar el código en `app\Services\`
3. Probar todos los endpoints
4. Implementar mejoras según `SEARCH_SERVICE_IMPLEMENTATION.md`

---

**Versión**: 1.0  
**Sistema**: Windows 10/11  
**Fecha**: Enero 2024

¡Diviértete explorando microservicios! 🚀

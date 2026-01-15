# Search Service - Guía de Implementación

## Resumen

Se ha creado exitosamente el **Search Service (Servicio de Búsqueda)** número 11 de la lista de servicios. Este es un microservicio de alta complejidad que proporciona búsqueda avanzada, filtrado, paginación y manejo de sugerencias.

---

## Estructura Creada

### Directorio Principal
```
LumenSearchApi/
```

### Archivos y Directorios Principales

#### 1. **Configuración**
- `.env` - Variables de entorno
- `composer.json` - Dependencias del proyecto
- `phpunit.xml` - Configuración de pruebas

#### 2. **Aplicación (app/)**

**Traits:**
- `Traits/ApiResponser.php` - Respuestas JSON estandarizadas
- `Traits/ConsumesExternalService.php` - Consumo de otros servicios

**Servicios:**
- `Services/SearchService.php` - Lógica principal de búsqueda
- `Services/BookService.php` - Consumidor del servicio de libros
- `Services/AuthorService.php` - Consumidor del servicio de autores
- `Services/CategoryService.php` - Consumidor del servicio de categorías (opcional)

**Controladores:**
- `Http/Controllers/SearchController.php` - Endpoints HTTP
- `Http/Controllers/Controller.php` - Controlador base

**Excepciones:**
- `Exceptions/Handler.php` - Manejo centralizado de errores

**Providers:**
- `Providers/AppServiceProvider.php` - Configuración de servicios

**Console:**
- `Console/Kernel.php` - Kernel de consola

#### 3. **Base de Datos (database/)**
- `migrations/2024_01_01_000000_create_search_cache_table.php` - Migración para caché
- `seeds/DatabaseSeeder.php` - Semillero de datos
- `factories/ModelFactory.php` - Factories para testing

#### 4. **Rutas (routes/)**
- `routes/web.php` - Definición de endpoints

#### 5. **Bootstrap**
- `bootstrap/app.php` - Inicializador de la aplicación
- `bootstrap/config.php` - Configuración central

#### 6. **Configuración (config/)**
- `config/app.php` - Configuración de aplicación
- `config/database.php` - Configuración de BD
- `config/cache.php` - Configuración de caché
- `config/queue.php` - Configuración de colas

#### 7. **Documentación**
- `readme.md` - Documentación del servicio

---

## Endpoints Implementados

### 1. GET /search
- **Descripción**: Búsqueda general de libros y autores
- **Parámetros**: q, category, sort, page, limit
- **Retorna**: Array con libros y autores

### 2. GET /search/books
- **Descripción**: Búsqueda específica de libros
- **Parámetros**: q, category, price_min, price_max, rating_min, sort, page, limit
- **Retorna**: Array de libros filtrados

### 3. GET /search/authors
- **Descripción**: Búsqueda específica de autores
- **Parámetros**: q, page, limit
- **Retorna**: Array de autores

### 4. GET /search/suggestions
- **Descripción**: Sugerencias de búsqueda
- **Parámetros**: q (mínimo 2 caracteres)
- **Retorna**: Array de sugerencias

### 5. GET /search/popular
- **Descripción**: Búsquedas/libros populares
- **Parámetros**: limit
- **Retorna**: Array de resultados populares

---

## Integración con el Gateway

Se han realizado los siguientes cambios en el Gateway:

### 1. Configuración (`LumenGatewayApi/config/services.php`)
```php
'search' => [
    'base_uri' => env('SEARCH_SERVICE_BASE_URL'),
    'secret' => env('SEARCH_SERVICE_SECRET'),
],
```

### 2. Variables de Entorno (`LumenGatewayApi/.env.example`)
```env
SEARCH_SERVICE_BASE_URL=http://localhost:8013
SEARCH_SERVICE_SECRET=
```

### 3. Servicio (`LumenGatewayApi/app/Services/SearchService.php`)
- Implementado con trait `ConsumesExternalService`
- Métodos para consumir todos los endpoints

### 4. Controlador (`LumenGatewayApi/app/Http/Controllers/SearchController.php`)
- 5 métodos públicos para cada endpoint

### 5. Rutas (`LumenGatewayApi/routes/web.php`)
```php
$router->get('/search', 'SearchController@index');
$router->get('/search/books', 'SearchController@searchBooks');
$router->get('/search/authors', 'SearchController@searchAuthors');
$router->get('/search/suggestions', 'SearchController@suggestions');
$router->get('/search/popular', 'SearchController@popular');
```

---

## Características Implementadas

### 1. Búsqueda Full-Text
- Búsqueda insensible a mayúsculas en títulos y descripciones
- Búsqueda en múltiples campos

### 2. Filtrado Avanzado
- Filtrado por categoría
- Filtrado por rango de precio (books)
- Filtrado por calificación mínima (books)
- Múltiples filtros simultáneos

### 3. Ordenamiento
- Ordenamiento por cualquier campo
- Soporte para orden ascendente/descendente (prefijo -)
- Ejemplo: `sort=title` o `sort=-title`

### 4. Paginación
- Parámetros `page` y `limit`
- Cálculo automático de offset
- Valor por defecto: 15 resultados por página

### 5. Sugerencias
- Búsqueda de sugerencias que comienzan con el término
- Diferenciación por tipo (book, author)
- Límite de 10 sugerencias

### 6. Búsquedas Populares
- Ordenamiento por rating (simulado)
- Configuración de límite

---

## Instalación y Uso

### Paso 1: Clonar/Descargar el Código
El código está en la carpeta `LumenSearchApi/`

### Paso 2: Instalar Dependencias
```bash
cd LumenSearchApi
composer install
```

### Paso 3: Configurar Variables de Entorno
```bash
# El archivo .env ya está configurado, pero verifica:
BOOKS_SERVICE_BASE_URL=http://localhost:8002
AUTHORS_SERVICE_BASE_URL=http://localhost:8001
CATEGORIES_SERVICE_BASE_URL=http://localhost:8015
```

### Paso 4: Ejecutar Migraciones (Opcional)
```bash
php artisan migrate
```

### Paso 5: Iniciar el Servicio
```bash
php -S localhost:8013 -t public
```

### Paso 6: Probar los Endpoints
```bash
# A través del Gateway
curl "http://localhost:8000/search?q=test"

# Directamente al servicio
curl "http://localhost:8013/search?q=test"
```

---

## Ejemplos de Uso

### 1. Búsqueda General
```bash
curl "http://localhost:8000/search?q=programming&sort=title"
```

### 2. Búsqueda de Libros con Paginación
```bash
curl "http://localhost:8000/search/books?q=science&page=1&limit=10"
```

### 3. Búsqueda de Autores
```bash
curl "http://localhost:8000/search/authors?q=asimov"
```

### 4. Obtener Sugerencias
```bash
curl "http://localhost:8000/search/suggestions?q=py"
```

### 5. Obtener Populares
```bash
curl "http://localhost:8000/search/popular?limit=5"
```

---

## Tecnologías Utilizadas

- **Framework**: Laravel Lumen 10
- **Lenguaje**: PHP 8.1+
- **Cliente HTTP**: Guzzle 7.8
- **Base de Datos**: SQLite (opcional para caché)

---

## Conceptos Educativos Cubiertos

✅ **Búsqueda Full-Text**: Implementación de búsqueda en texto completo  
✅ **Filtrado Avanzado**: Manejo de múltiples filtros  
✅ **Paginación**: Manejo de grandes conjuntos de datos  
✅ **Caché de Resultados**: Estructura preparada para implementar caché  
✅ **Agregación de Servicios**: Consumo de múltiples microservicios  
✅ **Manejo de Errores**: Tolerancia a fallos de servicios externos  

---

## Próximos Pasos (Mejoras Sugeridas)

1. **Implementar Caché Real**
   - Usar Redis para cachear resultados frecuentes
   - Invalidar caché después de actualizaciones

2. **Búsqueda Mejorada**
   - Implementar búsqueda Elasticsearch
   - Soporte para búsqueda fuzzy
   - Búsqueda avanzada con operadores lógicos

3. **Análisis de Búsquedas**
   - Registrar búsquedas populares
   - Análisis de tendencias

4. **Testing**
   - Pruebas unitarias del SearchService
   - Pruebas de integración con servicios externos

5. **Documentación OpenAPI**
   - Generar especificación OpenAPI 3.0
   - Documentación interactiva con Swagger

---

## Script de Prueba

Se ha creado `test_search.sh` con ejemplos de prueba. Para ejecutar:

```bash
chmod +x test_search.sh
bash test_search.sh
```

---

## Archivos Clave Modificados en el Gateway

1. `LumenGatewayApi/config/services.php` - Agregada configuración de Search
2. `LumenGatewayApi/.env.example` - Agregadas variables de Search
3. `LumenGatewayApi/routes/web.php` - Agregadas rutas de Search
4. `LumenGatewayApi/app/Services/SearchService.php` - Nuevo archivo
5. `LumenGatewayApi/app/Http/Controllers/SearchController.php` - Nuevo archivo

---

## Notas Importantes

⚠️ **Dependencias Externas**: El servicio requiere que Books Service y Authors Service estén disponibles  
⚠️ **Tolerancia a Fallos**: Si un servicio no responde, se retorna array vacío  
⚠️ **Performance**: Para grandes volúmenes, considera Elasticsearch  
⚠️ **Validación**: Considera agregar más validaciones según tus necesidades  

---

## Soporte

Para dudas o problemas, consulta:
- [README del Servicio](LumenSearchApi/readme.md)
- [Guía del Estudiante](guiaEstudiante.md)
- [Arquitectura General](arquitectura.md)

---

**Versión**: 1.0  
**Estado**: ✅ Completado  
**Última Actualización**: 2024

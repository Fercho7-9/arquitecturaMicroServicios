# Lumen Search Service

Servicio de búsqueda avanzada para libros y autores. Proporciona búsqueda full-text, filtrado, paginación y caché de resultados.

## Puerto
`8013`

## Endpoints

### 1. GET /search
Búsqueda general que retorna libros y autores

**Parámetros:**
- `q` (string): Término de búsqueda
- `category` (string): ID de categoría para filtrar
- `sort` (string): Campo para ordenar (ej: `title`, `-title`)
- `page` (integer): Página de resultados (default: 1)
- `limit` (integer): Límite de resultados por página (default: 15)

**Ejemplo:**
```bash
curl "http://localhost:8000/search?q=python&sort=title&page=1&limit=10"
```

**Respuesta:**
```json
{
  "data": {
    "books": [...],
    "authors": [...]
  }
}
```

---

### 2. GET /search/books
Búsqueda de libros con filtros avanzados

**Parámetros:**
- `q` (string): Término de búsqueda
- `category` (string): ID de categoría
- `price_min` (decimal): Precio mínimo
- `price_max` (decimal): Precio máximo
- `rating_min` (decimal): Calificación mínima
- `sort` (string): Campo para ordenar
- `page` (integer): Página de resultados
- `limit` (integer): Límite de resultados

**Ejemplo:**
```bash
curl "http://localhost:8000/search/books?q=programming&sort=title"
```

---

### 3. GET /search/authors
Búsqueda de autores

**Parámetros:**
- `q` (string): Término de búsqueda
- `page` (integer): Página de resultados
- `limit` (integer): Límite de resultados

**Ejemplo:**
```bash
curl "http://localhost:8000/search/authors?q=asimov"
```

---

### 4. GET /search/suggestions
Obtener sugerencias de búsqueda

**Parámetros:**
- `q` (string): Término de búsqueda (mínimo 2 caracteres)

**Ejemplo:**
```bash
curl "http://localhost:8000/search/suggestions?q=py"
```

**Respuesta:**
```json
{
  "data": [
    {
      "type": "book",
      "text": "Python Programming",
      "id": 5
    },
    {
      "type": "author",
      "text": "Pydoc Documentation",
      "id": 10
    }
  ]
}
```

---

### 5. GET /search/popular
Obtener búsquedas/libros populares

**Parámetros:**
- `limit` (integer): Límite de resultados (default: 10)

**Ejemplo:**
```bash
curl "http://localhost:8000/search/popular?limit=5"
```

---

## Instalación y Configuración

### 1. Instalar dependencias
```bash
cd LumenSearchApi
composer install
```

### 2. Configurar variables de entorno
```bash
cp .env.example .env
```

Edita el archivo `.env` con los valores correctos:
```env
BOOKS_SERVICE_BASE_URL=http://localhost:8002
AUTHORS_SERVICE_BASE_URL=http://localhost:8001
CATEGORIES_SERVICE_BASE_URL=http://localhost:8015
```

### 3. Iniciar el servicio
```bash
php -S localhost:8013 -t public
```

---

## Integración con Gateway

El servicio está disponible a través del Gateway en las mismas rutas:
- `http://localhost:8000/search`
- `http://localhost:8000/search/books`
- `http://localhost:8000/search/authors`
- `http://localhost:8000/search/suggestions`
- `http://localhost:8000/search/popular`

---

## Conceptos Educativos

### 1. Búsqueda Full-Text
Implementación de búsqueda en texto completo utilizando funciones de string de PHP.

### 2. Filtrado Avanzado
Manejo de múltiples filtros simultáneamente sobre colecciones de datos.

### 3. Paginación
Implementación de paginación para manejar grandes conjuntos de datos.

### 4. Caché de Resultados
Almacenamiento en caché de búsquedas frecuentes (puede mejorarse con Redis).

### 5. Agregación de Servicios
Consumo de múltiples microservicios y combinación de sus resultados.

---

## Estructura del Proyecto

```
LumenSearchApi/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── SearchController.php
│   ├── Services/
│   │   ├── SearchService.php
│   │   ├── BookService.php
│   │   ├── AuthorService.php
│   │   └── CategoryService.php
│   ├── Traits/
│   │   ├── ApiResponser.php
│   │   └── ConsumesExternalService.php
│   └── Exceptions/
│       └── Handler.php
├── bootstrap/
│   ├── app.php
│   └── config.php
├── routes/
│   └── web.php
├── .env
└── composer.json
```

---

## Ejemplos de Uso

### Buscar todos los libros de programación
```bash
curl "http://localhost:8000/search/books?q=programming&sort=title"
```

### Buscar autores clásicos
```bash
curl "http://localhost:8000/search/authors?q=shakespeare"
```

### Obtener sugerencias para "data"
```bash
curl "http://localhost:8000/search/suggestions?q=data"
```

### Obtener los 5 libros más populares
```bash
curl "http://localhost:8000/search/popular?limit=5"
```

### Búsqueda con paginación
```bash
curl "http://localhost:8000/search/books?q=science&page=2&limit=20"
```

---

## Notas Importantes

1. **Dependencias Externas**: Este servicio requiere que Books Service, Authors Service y opcionalmente Categories Service estén disponibles.

2. **Tolerancia a Fallos**: Si algún servicio externo no responde, se retornan arrays vacíos en lugar de fallar completamente.

3. **Performance**: Las búsquedas se hacen en memoria. Para grandes volúmenes, considera implementar ElasticSearch o similar.

4. **Validación**: Los parámetros de entrada se validan básicamente. Considera agregar más validaciones según sea necesario.

---

**Versión**: 1.0  
**Última actualización**: 2024

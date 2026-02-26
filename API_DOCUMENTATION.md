# Documentación de la API - M3 Stock (MVP Fase 1)

## Base URL

```
http://localhost:8000/api
```

La API está versionada. Los recursos del MVP están bajo **`/api/v1/`**.

## Formato de respuestas

Todas las respuestas son **JSON**. Se recomienda el header `Accept: application/json`.

---

## Autenticación

Endpoints públicos:

- **POST** `/api/register` — Registro
- **POST** `/api/login` — Login

Endpoints protegidos requieren el header:

```
Authorization: Bearer {token}
```

El token se obtiene en `/register` o `/login`. Además, el usuario debe estar **activo** (`is_active: true`); si no, se responde **403**.

### Roles (MVP)

| Rol        | Descripción breve |
|-----------|--------------------|
| `admin`   | CRUD materiales, categorías, proyectos; ver todos los movimientos; valor total inventario; gestión de usuarios. |
| `encargado` | Ver inventario, solicitar material, registrar consumo en proyectos, crear/editar proyectos. No editar costos ni ajustar inventario manualmente. |
| `operador`  | Registrar entradas, salidas, transferencias; ver materiales críticos. No crear proyectos ni modificar presupuesto. |

---

## Endpoints de autenticación

### 1. Registro de usuario

**POST** `/api/register`

**Body:**

```json
{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Respuesta (201):**

```json
{
    "message": "Usuario registrado exitosamente",
    "user": { "id": 1, "name": "Juan Pérez", "email": "juan@example.com", "created_at": "...", "updated_at": "..." },
    "token": "tu-token-de-acceso"
}
```

- `name`: requerido, string, max 255  
- `email`: requerido, email, único  
- `password`: requerido, min 8, confirmado  

---

### 2. Inicio de sesión

**POST** `/api/login`

**Body:**

```json
{
    "email": "juan@example.com",
    "password": "password123"
}
```

**Respuesta (200):** igual que registro (incluye `user` y `token`).  
**422:** credenciales incorrectas.

---

### 3. Usuario autenticado

**GET** `/api/me`  
**Headers:** `Authorization: Bearer {token}`

**Respuesta (200):**

```json
{
    "user": { "id": 1, "name": "...", "email": "...", "created_at": "...", "updated_at": "..." }
}
```

---

### 4. Cerrar sesión

**POST** `/api/logout`  
**Headers:** `Authorization: Bearer {token}`

**Respuesta (200):** `{ "message": "Sesión cerrada exitosamente" }`

---

### 5. Verificar token

**GET** `/api/verify-token`  
**Headers:** `Authorization: Bearer {token}`

**Respuesta (200):** `{ "message": "Token verificado exitosamente", "token": "..." }`

---

## API v1 – Recursos MVP

Todos los endpoints siguientes requieren **autenticación** y **usuario activo**. Base: **`/api/v1/`**.

### Paginación

En listados se aceptan:

- `page`: número de página (default 1)
- `per_page`: 1–100 (default 15)

Las respuestas paginadas incluyen:

- `data`: array de recursos
- `links`: first, last, prev, next
- `meta`: current_page, last_page, per_page, total, from, to

---

### Resumen de inventario

**GET** `/api/v1/inventory/summary`

Devuelve valor total del inventario (suma de cantidad × costo por material) y lista de **materiales críticos** (stock &lt; stock mínimo).

**Permisos:** todos los roles autenticados.

**Respuesta (200):**

```json
{
    "total_value": 125000.50,
    "critical_count": 2,
    "critical_materials": [
        {
            "id": 1,
            "sku": "MAT-001",
            "name": "Cemento",
            "category_id": 1,
            "unit": "bolsa",
            "price": 12.5,
            "stock": 5,
            "min_stock": 20,
            "is_critical": true,
            "total_value": 62.5,
            "is_active": true,
            "created_at": "...",
            "updated_at": "..."
        }
    ]
}
```

---

### Categorías

| Método   | Ruta                          | Descripción        | Roles   |
|----------|-------------------------------|--------------------|---------|
| GET      | `/api/v1/categories`          | Listar (paginado)  | Todos   |
| GET      | `/api/v1/categories/{id}`      | Ver una            | Todos   |
| POST     | `/api/v1/categories`          | Crear              | admin   |
| PUT/PATCH| `/api/v1/categories/{id}`      | Actualizar         | admin   |
| DELETE   | `/api/v1/categories/{id}`      | Eliminar           | admin   |

**Query (listado):**

- `active`: 1 para solo activas

**Body (POST):**

```json
{
    "name": "Construcción",
    "description": "Materiales de construcción",
    "is_active": true
}
```

**Body (PATCH):** mismos campos opcionales.

**Respuesta (201/200):** objeto categoría con `id`, `name`, `description`, `is_active`, `created_at`, `updated_at`.  
**204:** en DELETE.

---

### Materiales

| Método   | Ruta                          | Descripción        | Roles   |
|----------|-------------------------------|--------------------|---------|
| GET      | `/api/v1/materials`           | Listar (paginado)  | Todos   |
| GET      | `/api/v1/materials/{id}`      | Ver uno            | Todos   |
| POST     | `/api/v1/materials`          | Crear              | admin   |
| PUT/PATCH| `/api/v1/materials/{id}`      | Actualizar         | admin   |
| DELETE   | `/api/v1/materials/{id}`      | Eliminar           | admin   |

**Query (listado):**

- `category_id`: filtrar por categoría
- `critical`: 1 para materiales con stock &lt; mínimo
- `active`: 1 para solo activos
- `search`: búsqueda por nombre o SKU

**Body (POST):**

```json
{
    "sku": "MAT-001",
    "name": "Cemento gris",
    "description": "Bolsa 50 kg",
    "category_id": 1,
    "unit": "bolsa",
    "price": 12.50,
    "stock": 100,
    "min_stock": 20,
    "is_active": true
}
```

**Respuesta:** objeto material con `id`, `sku`, `name`, `description`, `category_id`, `category` (si aplica), `unit`, `price`, `stock`, `min_stock`, `is_critical`, `total_value`, `is_active`, timestamps.

---

### Proyectos (obras)

| Método   | Ruta                          | Descripción        | Roles        |
|----------|-------------------------------|--------------------|--------------|
| GET      | `/api/v1/projects`            | Listar (paginado) | Todos        |
| GET      | `/api/v1/projects/{id}`       | Ver uno            | Todos        |
| POST     | `/api/v1/projects`            | Crear              | admin, encargado |
| PUT/PATCH| `/api/v1/projects/{id}`       | Actualizar         | admin, encargado |
| DELETE   | `/api/v1/projects/{id}`       | Eliminar           | admin        |

**Query (listado):**

- `status`: activo | pausado | finalizado
- `active`: 1 para solo activos

**Body (POST):**

```json
{
    "name": "Obra Norte",
    "description": "Edificio residencial",
    "status": "activo",
    "budget": 50000.00,
    "is_active": true
}
```

**Respuesta:** objeto proyecto con `id`, `name`, `description`, `status`, `budget`, `is_active`, timestamps.

---

### Movimientos de inventario

Cada movimiento guarda: usuario, fecha, proyecto (opcional), material, cantidad, costo unitario (opcional), nota. Tipos: **entrada**, **salida**, **transferencia**, **ajuste**.

| Método | Ruta                            | Descripción     | Roles   |
|--------|----------------------------------|-----------------|---------|
| GET    | `/api/v1/movements`              | Listar (paginado) | Todos   |
| GET    | `/api/v1/movements/{id}`         | Ver uno         | Todos   |
| POST   | `/api/v1/movements`              | Registrar       | Todos   |

**Query (listado):**

- `type`: entrada | salida | transferencia | ajuste
- `material_id`: ID del material
- `project_id`: ID del proyecto
- `from_date`, `to_date`: rango de fechas (YYYY-MM-DD)

**Body (POST):**

```json
{
    "type": "entrada",
    "material_id": 1,
    "quantity": 50,
    "unit_cost": 12.50,
    "note": "Recepción proveedor X",
    "movement_date": "2026-02-25",
    "project_id": null
}
```

- **entrada / ajuste:** `quantity` &gt; 0 (aumenta stock).
- **salida / transferencia:** `quantity` &lt; 0 (reduce stock). No puede superar el stock actual.

**Respuesta (201):** objeto movimiento con `id`, `type`, `user_id`, `user`, `project_id`, `project`, `material_id`, `material`, `quantity`, `unit_cost`, `note`, `movement_date`, `created_at`.

---

## Códigos de estado HTTP

- **200 OK:** Solicitud exitosa
- **201 Created:** Recurso creado
- **204 No Content:** Eliminación exitosa
- **400 Bad Request:** Petición inválida
- **401 Unauthorized:** Token ausente o inválido
- **403 Forbidden:** Usuario inactivo o sin permiso para la acción
- **404 Not Found:** Recurso no encontrado
- **422 Unprocessable Entity:** Error de validación
- **500 Internal Server Error:** Error interno

---

## Formato de errores

**Validación (422):**

```json
{
    "message": "Error de validación",
    "errors": {
        "email": ["El correo electrónico es obligatorio"],
        "quantity": ["No hay stock suficiente. Stock actual: 10"]
    }
}
```

**No autenticado (401):**

```json
{
    "message": "Token no proporcionado"
}
```

**Sin permiso (403):**

```json
{
    "message": "No tiene permiso para realizar esta acción."
}
```

**Usuario desactivado (403):**

```json
{
    "message": "Usuario desactivado. Contacte al administrador."
}
```

---

## Ejemplos de uso

### cURL – Listar materiales críticos

```bash
curl -X GET "http://localhost:8000/api/v1/materials?critical=1&per_page=20" \
  -H "Authorization: Bearer tu-token"
```

### cURL – Registrar entrada

```bash
curl -X POST "http://localhost:8000/api/v1/movements" \
  -H "Authorization: Bearer tu-token" \
  -H "Content-Type: application/json" \
  -d '{
    "type": "entrada",
    "material_id": 1,
    "quantity": 30,
    "movement_date": "2026-02-25",
    "note": "Ingreso almacén"
  }'
```

### cURL – Resumen inventario

```bash
curl -X GET "http://localhost:8000/api/v1/inventory/summary" \
  -H "Authorization: Bearer tu-token"
```

---

## CORS

La API acepta peticiones desde cualquier origen. En producción conviene restringir en `config/cors.php` a los dominios del frontend.

---

## Notas

1. **Tokens:** Se almacenan hasheados (SHA-256). Configurar expiración en la migración si se desea.
2. **HTTPS:** En producción usar HTTPS.
3. **Rate limiting:** Recomendable en login y endpoints públicos.
4. **MVP Fase 1:** Importación masiva (CSV) y gestión de usuarios vía API quedan para fases posteriores; la estructura de roles y permisos ya está preparada.

# Documentación de la API - BuzzWave Dashboard

## Base URL

```
http://localhost:8000/api
```

## ⚠️ Importante: Formato de Respuestas

Todas las respuestas de la API son en formato **JSON**, incluyendo los errores. Asegúrate de incluir el header `Accept: application/json` en tus peticiones (aunque no es obligatorio, ya que la API está configurada para responder siempre en JSON).

## Endpoints de Autenticación

### 1. Registro de Usuario

**POST** `/register`

Registra un nuevo usuario en el sistema.

**Request Body:**

```json
{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201 Created):**

```json
{
    "message": "Usuario registrado exitosamente",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "2026-01-15T16:30:00.000000Z",
        "updated_at": "2026-01-15T16:30:00.000000Z"
    },
    "token": "tu-token-de-acceso-aqui"
}
```

**Validaciones:**

-   `name`: requerido, string, máximo 255 caracteres
-   `email`: requerido, email válido, único en la base de datos
-   `password`: requerido, mínimo 8 caracteres, debe coincidir con password_confirmation

---

### 2. Inicio de Sesión

**POST** `/login`

Autentica un usuario existente.

**Request Body:**

```json
{
    "email": "juan@example.com",
    "password": "password123"
}
```

**Response (200 OK):**

```json
{
    "message": "Inicio de sesión exitoso",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "2026-01-15T16:30:00.000000Z",
        "updated_at": "2026-01-15T16:30:00.000000Z"
    },
    "token": "tu-token-de-acceso-aqui"
}
```

**Validaciones:**

-   `email`: requerido, email válido
-   `password`: requerido

**Errores:**

-   422: Credenciales incorrectas

---

### 3. Obtener Usuario Autenticado

**GET** `/me`

Obtiene la información del usuario autenticado.

**Headers:**

```
Authorization: Bearer {token}
```

**Response (200 OK):**

```json
{
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "2026-01-15T16:30:00.000000Z",
        "updated_at": "2026-01-15T16:30:00.000000Z"
    }
}
```

**Errores:**

-   401: Token no proporcionado o inválido

---

### 4. Cerrar Sesión

**POST** `/logout`

Cierra la sesión del usuario autenticado y revoca el token.

**Headers:**

```
Authorization: Bearer {token}
```

**Response (200 OK):**

```json
{
    "message": "Sesión cerrada exitosamente"
}
```

---

## Autenticación

Todos los endpoints protegidos requieren un token de autenticación en el header:

```
Authorization: Bearer {tu-token-aqui}
```

El token se obtiene al registrarse o iniciar sesión.

---

## Códigos de Estado HTTP

-   `200 OK`: Solicitud exitosa
-   `201 Created`: Recurso creado exitosamente
-   `401 Unauthorized`: No autenticado o token inválido
-   `422 Unprocessable Entity`: Error de validación
-   `500 Internal Server Error`: Error interno del servidor

## Formato de Errores

Todos los errores se devuelven en formato JSON:

**Error de validación (422):**

```json
{
    "message": "Error de validación",
    "errors": {
        "email": ["El correo electrónico es obligatorio"],
        "password": ["La contraseña es obligatoria"]
    }
}
```

**Error de autenticación (401):**

```json
{
    "message": "Token no proporcionado"
}
```

**Error de credenciales (422):**

```json
{
    "message": "Las credenciales proporcionadas son incorrectas.",
    "errors": {
        "email": ["Las credenciales proporcionadas son incorrectas."]
    }
}
```

---

## Ejemplos de Uso

### Con cURL

**Registro:**

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**Login:**

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "juan@example.com",
    "password": "password123"
  }'
```

**Obtener usuario:**

```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer tu-token-aqui"
```

**Logout:**

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer tu-token-aqui"
```

### Con JavaScript (Fetch API)

```javascript
// Registro
const register = async () => {
    const response = await fetch("http://localhost:8000/api/register", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({
            name: "Juan Pérez",
            email: "juan@example.com",
            password: "password123",
            password_confirmation: "password123",
        }),
    });
    const data = await response.json();
    console.log(data);
};

// Login
const login = async () => {
    const response = await fetch("http://localhost:8000/api/login", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({
            email: "juan@example.com",
            password: "password123",
        }),
    });
    const data = await response.json();
    localStorage.setItem("token", data.token);
    return data;
};

// Obtener usuario autenticado
const getMe = async () => {
    const token = localStorage.getItem("token");
    const response = await fetch("http://localhost:8000/api/me", {
        headers: {
            Authorization: `Bearer ${token}`,
        },
    });
    const data = await response.json();
    return data;
};

// Logout
const logout = async () => {
    const token = localStorage.getItem("token");
    const response = await fetch("http://localhost:8000/api/logout", {
        method: "POST",
        headers: {
            Authorization: `Bearer ${token}`,
        },
    });
    localStorage.removeItem("token");
    return await response.json();
};
```

---

## CORS

La API está configurada para aceptar peticiones desde cualquier origen. En producción, deberías configurar `config/cors.php` para permitir solo los dominios específicos de tu frontend.

---

## Notas Importantes

1. **Seguridad**: Todos los tokens se almacenan hasheados en la base de datos usando SHA-256
2. **Tokens**: Los tokens no tienen expiración por defecto, pero puedes configurarla en la migración
3. **HTTPS**: En producción, asegúrate de usar HTTPS para todas las peticiones
4. **Rate Limiting**: Considera agregar rate limiting para prevenir ataques de fuerza bruta

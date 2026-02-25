# BuzzWave Dashboard - Backend API

API REST construida con Laravel 12 para el sistema de autenticación de BuzzWave Dashboard.

## 🚀 Características

- ✅ Registro de usuarios
- ✅ Inicio de sesión
- ✅ Autenticación con tokens Bearer
- ✅ Obtener información del usuario autenticado
- ✅ Cerrar sesión
- ✅ Validación de datos con mensajes en español
- ✅ CORS configurado
- ✅ Sistema de tokens personalizado

## 📋 Requisitos

- PHP >= 8.2
- Composer
- SQLite (o cualquier base de datos compatible con Laravel)

## 🔧 Instalación

1. **Instalar dependencias:**
```bash
composer install
```

2. **Configurar el archivo .env:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Ejecutar migraciones:**
```bash
php artisan migrate
```

4. **Iniciar el servidor:**
```bash
php artisan serve
```

El servidor estará disponible en `http://localhost:8000`

## 📚 Documentación de la API

Consulta el archivo [API_DOCUMENTATION.md](./API_DOCUMENTATION.md) para ver todos los endpoints disponibles, ejemplos de uso y códigos de respuesta.

## 🔐 Autenticación

La API utiliza tokens Bearer para la autenticación. Después de registrarte o iniciar sesión, recibirás un token que debes incluir en el header `Authorization` de todas las peticiones protegidas:

```
Authorization: Bearer {tu-token}
```

## 🧪 Probar la API

### Usando cURL

**1. Registrar un usuario:**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**2. Iniciar sesión:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

**3. Obtener usuario (reemplaza TOKEN con el token recibido):**
```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer TOKEN"
```

### Usando Postman o Insomnia

1. Importa la colección de endpoints desde la documentación
2. Configura la variable de entorno `base_url` como `http://localhost:8000/api`
3. Después de login/register, guarda el token en una variable de entorno
4. Usa `{{token}}` en el header Authorization de las peticiones protegidas

## 📁 Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── AuthController.php    # Controlador de autenticación
│   ├── Middleware/
│   │   └── AuthenticateWithToken.php # Middleware de autenticación
│   └── Requests/
│       ├── LoginRequest.php          # Validación de login
│       └── RegisterRequest.php       # Validación de registro
└── Models/
    └── User.php                      # Modelo de usuario

database/
└── migrations/
    └── 2026_01_15_*_create_personal_access_tokens_table.php

routes/
└── api.php                           # Rutas de la API
```

## 🛠️ Endpoints Disponibles

| Método | Endpoint | Autenticación | Descripción |
|--------|----------|---------------|-------------|
| POST | `/api/register` | No | Registrar nuevo usuario |
| POST | `/api/login` | No | Iniciar sesión |
| GET | `/api/me` | Sí | Obtener usuario autenticado |
| POST | `/api/logout` | Sí | Cerrar sesión |

## ⚙️ Configuración de CORS

El archivo `config/cors.php` está configurado para aceptar peticiones desde cualquier origen en desarrollo. Para producción, modifica:

```php
'allowed_origins' => ['https://tu-dominio-frontend.com'],
```

## 🔒 Seguridad

- Las contraseñas se hashean con bcrypt
- Los tokens se almacenan hasheados con SHA-256
- Validación de datos en todas las peticiones
- Protección contra ataques CSRF en rutas web

## 🐛 Solución de Problemas

### Error: "Token no proporcionado"
Asegúrate de incluir el header `Authorization: Bearer {token}` en tus peticiones.

### Error: "Las credenciales proporcionadas son incorrectas"
Verifica que el email y la contraseña sean correctos.

### Error: "Este correo electrónico ya está registrado"
El email ya existe en la base de datos. Usa otro email o inicia sesión.

## 📝 Notas de Desarrollo

- El sistema usa SQLite por defecto para facilitar el desarrollo
- Los tokens no expiran por defecto (puedes configurar expiración en la migración)
- Todos los mensajes de error están en español
- La API devuelve respuestas en formato JSON

## 🚀 Próximos Pasos

Algunas mejoras sugeridas para producción:

1. Agregar rate limiting para prevenir ataques de fuerza bruta
2. Implementar refresh tokens
3. Agregar verificación de email
4. Implementar recuperación de contraseña
5. Agregar logs de auditoría
6. Configurar CORS específico para tu dominio
7. Implementar expiración de tokens

## 📄 Licencia

MIT

## 👤 Autor

BuzzWave Team

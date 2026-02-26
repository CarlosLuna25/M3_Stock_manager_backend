# MVP Fase 1

> **Lo mínimo que genera valor real**

---

## 1. Gestión de Inventario Centralizada

- **CRUD de materiales**
- **Categorías**
- **Unidad**
- **Stock actual**
- **Stock mínimo**
- **Valor total de inventario** (suma simple: cantidad × costo)

*Nada de métricas históricas todavía.*

---

## 2. Movimientos con Trazabilidad *(Clave)*

- **Entrada**
- **Salida**
- **Transferencia a obra**
- **Ajuste**

Cada movimiento debe guardar:

| Campo              | Descripción        |
|--------------------|--------------------|
| Usuario            | —                  |
| Fecha              | —                  |
| Proyecto asociado  | —                  |
| Cantidad           | —                  |
| Nota               | —                  |

*Esta es la columna vertebral del sistema.*

---

## 3. Proyectos (Obras)

- **Crear proyecto**
- **Estado:** Activo / Pausado / Finalizado
- **Presupuesto asignado** (solo número, sin analítica compleja aún)

Y permitir:

- **Asignar consumo de materiales al proyecto**

---

## 4. Alertas de Stock Mínimo

Solo:

- Badge rojo
- Filtro “Materiales críticos”

*Sin automatización de compra aún.*

---

## 5. Importación Masiva *(Muy buen punto)*

Clave para adopción rápida.

- **CSV**
- **Validación básica**
- **Vista previa**

*Eso acelera onboarding.*

---

## Usuarios

### 1. Administrador

- Crear / editar materiales
- Crear proyectos
- Ver todos los movimientos
- Exportar
- Ver valor total inventario
- Gestión de usuarios

*Es el dueño del sistema.*

---

### 2. Encargado de Obra (en teoria los arquitectos)

- Ver inventario disponible
- Solicitar material
- Registrar consumo en proyectos
- Ver consumo de sus proyectos

**No debe:**

- Editar costos
- Ajustar inventario manualmente

---

### 3. Operador (Almacén)

- Registrar entradas
- Registrar salidas
- Registrar transferencias
- Ver materiales críticos

**No debe:**

- Crear proyectos
- Modificar presupuesto

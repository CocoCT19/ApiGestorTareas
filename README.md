# 📌 API Gestor de Tareas (Laravel)

API REST construida con Laravel para gestionar usuarios, proyectos y tareas.  
Incluye registro, login con tokens (Laravel Sanctum), CRUD de proyectos y CRUD de tareas dentro de cada proyecto.

---

## 🚀 Características

- Registro de usuarios
- Inicio de sesión con token
- Crear, editar y eliminar proyectos
- Fecha de creación y fecha límite por proyecto
- Crear, editar y eliminar tareas dentro de proyectos
- Validaciones completas
- Estructura lista para producción

---

## 📂 Clonar el repositorio

```bash
git clone https://github.com/CocoCT19/ApiGestorTareas.git
cd ApiGestorTareas
```

---

## ⚙️ Instalación

### 1. Instalar dependencias
```bash
composer install
```

### 2. Crear archivo `.env`
```bash
cp .env.example .env
```

### 3. Generar key de Laravel
```bash
php artisan key:generate
```

### 4. Configurar la base de datos  
Edita en `.env`:

```
DB_DATABASE=api_gestor_tareas
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrar tablas
```bash
php artisan migrate
```

---

## ▶️ Iniciar servidor

```bash
php artisan serve
```

La API quedará en:

```
http://127.0.0.1:8000
```

---

# 🔐 Autenticación

Se usa **Laravel Sanctum**.

## 🔹 Registro

**POST** `/api/register`

Body:
```json
{
  "name": "Luis",
  "email": "correo@example.com",
  "password": "12345678",
  "password_confirmation": "12345678"
}
```

## 🔹 Login

**POST** `/api/login`

```json
{
  "email": "correo@example.com",
  "password": "12345678"
}
```

Devuelve un token.

Para usarlo:
```
Authorization: Bearer TU_TOKEN
```

---

# 📁 Endpoints principales

## 📌 Proyectos

| Método | Ruta | Descripción |
|--------|-------|-------------|
| GET | /api/projects | Listar proyectos |
| POST | /api/projects | Crear proyecto |
| GET | /api/projects/{id} | Ver proyecto |
| PUT | /api/projects/{id} | Actualizar proyecto |
| DELETE | /api/projects/{id} | Eliminar proyecto |

### Ejemplo crear proyecto

```json
{
  "title": "Proyecto ejemplo",
  "description": "Descripción...",
  "deadline": "2025-12-20 23:59:59"
}
```

---

## 📌 Tareas

| Método | Ruta | Descripción |
|--------|-------|-------------|
| GET | /api/projects/{id}/tasks | Listar tareas |
| POST | /api/projects/{id}/tasks | Crear tarea |
| PUT | /api/tasks/{id} | Actualizar tarea |
| DELETE | /api/tasks/{id} | Eliminar tarea |

---

# 🧪 Tests

```bash
php artisan test
```

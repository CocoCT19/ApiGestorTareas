# Documentación de la API: Gestor de Tareas

## Introducción

El proyecto **ApiGestorTareas** es una **API RESTful** diseñada para la gestión de proyectos y tareas. Está construida sobre el *framework* **Laravel**, lo que garantiza una arquitectura robusta, escalable y mantenible. La API utiliza **Laravel Sanctum** para la autenticación de usuarios, proporcionando un sistema seguro basado en *tokens* para proteger las rutas de la aplicación.

## 1. Información Técnica y Versión

| Característica | Detalle |
| :--- | :--- |
| **Framework** | Laravel |
| **Versión de Laravel** | `^10.10` |
| **Lenguaje de Programación** | PHP |
| **Versión de PHP Requerida** | `^8.1` |
| **Autenticación** | Laravel Sanctum (`^3.3`) |
| **Base de Datos** | MySQL (Configuración por defecto) |
| **Propósito** | Gestión de Proyectos y Tareas |

## 2. Configuración y Despliegue

Para poner en funcionamiento la API, se deben seguir los siguientes pasos:

1.  **Clonar o Descomprimir el Proyecto:**
    Descomprima el archivo `ApiGestorTareas.zip` en su entorno de desarrollo.

2.  **Instalar Dependencias:**
    Navegue hasta el directorio raíz del proyecto (`/home/ubuntu/ApiGestorTareas/ApiGestorTareas`) y ejecute el siguiente comando para instalar las dependencias de PHP:
    ```bash
    composer install
    ```

3.  **Configuración del Entorno:**
    Cree el archivo de configuración `.env` a partir del ejemplo proporcionado:
    ```bash
    cp .env.example .env
    ```

4.  **Generar Clave de Aplicación:**
    Genere la clave de aplicación de Laravel:
    ```bash
    php artisan key:generate
    ```

5.  **Configuración de la Base de Datos:**
    Edite el archivo `.env` y configure los parámetros de conexión a su base de datos MySQL. Los valores por defecto son:
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=laravel # Cambiar por el nombre de su base de datos
    DB_USERNAME=root    # Cambiar por su usuario de BD
    DB_PASSWORD=        # Cambiar por su contraseña de BD
    ```

6.  **Ejecutar Migraciones:**
    Ejecute las migraciones para crear las tablas de la base de datos:
    ```bash
    php artisan migrate
    ```

7.  **Iniciar el Servidor (Opcional):**
    Para probar la API localmente, puede iniciar el servidor de desarrollo de Laravel:
    ```bash
    php artisan serve
    ```
    La API estará disponible en `http://127.0.0.1:8000/api/`.

## 3. Modelos de Datos (Entidades)

La API gestiona dos entidades principales, con una relación de uno a muchos (`User` -> `Project` -> `Task`).

| Modelo | Atributos Clave | Relaciones |
| :--- | :--- | :--- |
| **User** | `name`, `email`, `password` | Tiene muchos `Project`s. |
| **Project** | `user_id`, `name`, `description`, `deadline` (fecha y hora) | Pertenece a un `User`. Tiene muchas `Task`s. |
| **Task** | `project_id`, `title`, `description`, `completed` (booleano) | Pertenece a un `Project`. |

## 4. Endpoints de la API

Todos los *endpoints* deben ser prefijados con `/api/`. Las rutas protegidas requieren un *token* de autenticación **Sanctum** en el encabezado `Authorization: Bearer <token>`.

### 4.1. Autenticación (Rutas Públicas)

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `POST` | `/register` | Registra un nuevo usuario. |
| `POST` | `/login` | Inicia sesión y devuelve un *token* de autenticación. |

### 4.2. Rutas Protegidas (Requieren Token)

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `POST` | `/logout` | Cierra la sesión del usuario actual. |
| `GET` | `/user` | Obtiene la información del usuario autenticado. |

### 4.3. Gestión de Proyectos (`/api/projects`)

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `GET` | `/projects` | Lista todos los proyectos del usuario autenticado. |
| `POST` | `/projects` | Crea un nuevo proyecto. |
| `GET` | `/projects/{project}` | Muestra un proyecto específico. |
| `PUT` | `/projects/{project}` | Actualiza un proyecto específico. |
| `DELETE` | `/projects/{project}` | Elimina un proyecto específico. |

### 4.4. Gestión de Tareas (`/api/projects/{project}/tasks`)

Las tareas están anidadas bajo un proyecto específico.

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `GET` | `/projects/{project}/tasks` | Lista todas las tareas de un proyecto. |
| `POST` | `/projects/{project}/tasks` | Crea una nueva tarea en el proyecto. |
| `GET` | `/projects/{project}/tasks/{task}` | Muestra una tarea específica de un proyecto. |
| `PUT` | `/projects/{project}/tasks/{task}` | Actualiza una tarea específica. |
| `PATCH` | `/projects/{project}/tasks/{task}/complete` | Alterna el estado `completed` de una tarea. |
| `DELETE` | `/projects/{project}/tasks/{task}` | Elimina una tarea específica. |

## 5. Uso de la API (Ejemplo de Flujo)

El flujo de uso típico para la aplicación web que consumirá esta API es el siguiente:

1.  **Registro/Inicio de Sesión:** El cliente web llama a `/api/register` o `/api/login` para obtener un *token* de autenticación.
2.  **Almacenamiento del Token:** El cliente web debe almacenar este *token* de forma segura (por ejemplo, en *localStorage* o *cookies* HTTP-only).
3.  **Acceso a Recursos:** Para cualquier otra solicitud, el cliente web debe incluir el *token* en el encabezado `Authorization` de la siguiente manera:
    ```
    Authorization: Bearer <el_token_obtenido>
    ```
4.  **Gestión de Proyectos:** El cliente puede listar los proyectos con `GET /api/projects` y crear nuevos con `POST /api/projects`.
5.  **Gestión de Tareas:** Para trabajar con tareas, el cliente debe usar la ruta anidada, por ejemplo, para crear una tarea en el proyecto con ID `1`: `POST /api/projects/1/tasks`.

---

# API de Gestión de Tareas — Práctica API-First

**Instituto Tecnológico de Celaya**
**Materia:** Tópicos Avanzados de Programación Web
**Alumno:** Rafael Barranco Mendoza

## Descripción del Proyecto

Este proyecto es una implementación de una API REST siguiendo el enfoque **API-First**. Primero se diseñó el contrato de la API utilizando la especificación OpenAPI (`openapi.yaml`) y posteriormente se implementó el backend funcional.

El sistema permite gestionar una lista de tareas mediante operaciones CRUD y está protegido mediante autenticación por tokens (Bearer Token), integrándose con un sistema de Login previamente implementado.

## Tecnologías Utilizadas

* **Backend:** PHP nativo con arquitectura MVC y PDO.
* **Base de Datos:** MariaDB / MySQL.
* **Documentación:** Node.js, Express, Swagger UI Express y YAML.
* **Entorno:** WSL2 (Debian) y Apache Server.

## Requisitos Previos

* Servidor Apache y MariaDB funcionando en el entorno local.
* Node.js LTS y npm instalados.
* Contar con las tablas `api_users` y `api_tokens` previamente configuradas en la base de datos.

## Instalación y Configuración

### 1. Base de Datos

Asegúrate de ejecutar el siguiente script SQL para crear la tabla de tareas:

```sql
CREATE TABLE IF NOT EXISTS api_tareas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    completada TINYINT(1) DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
```

### 2. Instalar Dependencias

Navega a la carpeta `/api` desde la terminal y ejecuta:

```bash
npm install
```

## Ejecución

### 1. Levantar la Documentación Interactiva

Inicia el servidor de documentación mediante:

```bash
node index.js
```

La documentación estará disponible en:

```text
http://localhost:3001/api-docs
```

### 2. Consumir la API

El backend desarrollado en PHP se ejecuta mediante Apache.

La URL base de la API es:

```text
http://localhost/api/public/v2/
```

## Autenticación

Todas las rutas relacionadas con las tareas están protegidas mediante `AuthMiddleware`.

Para interactuar con la API, primero se debe obtener un token realizando una petición `POST` a:

```text
/v2/login
```

utilizando credenciales válidas.

El `access_token` obtenido debe incluirse en los headers de las siguientes peticiones utilizando el esquema:

```text
Authorization: Bearer <tu_token>
```

## Endpoints Principales

| Método | Ruta              | Descripción                                  |
| ------ | ----------------- | -------------------------------------------- |
| POST   | `/v2/login`       | Autenticación y generación de token          |
| GET    | `/v2/tareas`      | Lista todas las tareas registradas           |
| POST   | `/v2/tareas`      | Crea una nueva tarea                         |
| GET    | `/v2/tareas/{id}` | Obtiene los detalles de una tarea específica |
| PUT    | `/v2/tareas/{id}` | Actualiza el estado de una tarea             |

## Ejemplo de Creación de una Tarea

La creación de una tarea requiere enviar los datos correspondientes en el cuerpo de la petición:

```json
{
    "titulo": "Realizar práctica API-First",
    "completada": false
}
```

La petición debe incluir el token de autenticación:

```text
Authorization: Bearer <tu_token>
```

## Documentación OpenAPI

El contrato de la API se encuentra definido en el archivo:

```text
openapi.yaml
```

Este archivo describe los endpoints, métodos HTTP, parámetros, esquemas de datos, respuestas y mecanismos de autenticación utilizados por la API.

La documentación interactiva generada con Swagger UI puede consultarse en:

```text
http://localhost:3001/api-docs
```

## Evidencias (Capturas de Pantalla)

**Captura 1: Servidor corriendo en consola (WSL)**

> Levantando el servidor de Node.js en el puerto 3001.

![Captura 1](evidencias/captura1.png)

**Captura 2: Swagger UI**

> Interfaz interactiva mostrando los 4 endpoints documentados en el contrato OpenAPI.

![Captura 2](evidencias/captura2.png)

**Captura 3: GET /tareas**

> Petición en Insomnia mostrando la lista de tareas con Status 200 OK.

![Captura 3](evidencias/captura3.png)

**Captura 4: POST /tareas**

> Creación de una nueva tarea obteniendo el Status 201 Created.

![Captura 4](evidencias/captura4.png)

**Captura 5: GET /tareas/{id}**

> Consulta de la tarea recién creada mediante su ID (Status 200 OK).

![Captura 5](evidencias/captura5.png)

**Captura 6: PUT /tareas/{id}**

> Actualización del estado "completada" de la tarea (Status 200 OK).

![Captura 6](ruta/a/tu/captura6.png)

## Arquitectura

La estructura del proyecto está organizada de la siguiente manera:

```text
api/
├── config/
├── core/
│   ├── middleware/
│   │   └── AuthMiddleware.php
│   └── Router.php
├── models/
├── public/
│   └── index.php
├── resources/
│   ├── v1/
│   └── v2/
│       ├── AuthResource.php
│       ├── TareaResource.php
│       └── UserResource.php
├── services/
├── index.js
├── openapi.yaml
├── package.json
└── README.md
```

La separación de responsabilidades permite mantener el código organizado y facilita el mantenimiento y la escalabilidad del proyecto.

## Flujo de Autenticación

El flujo básico para consumir la API es:

```text
1. Usuario envía credenciales
          |
          v
2. POST /v2/login
          |
          v
3. API valida las credenciales
          |
          v
4. Se genera un access_token
          |
          v
5. Cliente utiliza Bearer Token
          |
          v
6. AuthMiddleware valida el token
          |
          v
7. Acceso a los endpoints de tareas
```

## Objetivo de la Práctica

El objetivo principal es aplicar el paradigma **API-First**, diseñando primero el contrato de la API mediante OpenAPI y posteriormente desarrollando la implementación del backend a partir de dicho contrato.

Este enfoque permite establecer desde el inicio una estructura clara para la comunicación entre clientes y servidores, facilitando la documentación, integración, mantenimiento y escalabilidad de la API.

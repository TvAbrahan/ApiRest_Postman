# API REST con JWT en PHP

## Descripción

API REST desarrollada en PHP para la gestión de productos, implementando autenticación mediante JSON Web Token (JWT) y almacenamiento seguro de contraseñas utilizando `password_hash()` y `password_verify()`.

El sistema permite registrar usuarios desde una interfaz web, autenticarlos mediante login y acceder a operaciones CRUD protegidas mediante JWT.

---

# Tecnologías Utilizadas

* PHP 8
* MySQL
* Composer
* Firebase PHP-JWT
* Bootstrap 5
* Postman
* WampServer

---

# Características

* Registro de usuarios mediante interfaz web.
* Inicio de sesión mediante interfaz web.
* Inicio de sesión mediante Postman.
* Generación de JWT.
* Validación de JWT.
* Contraseñas cifradas con BCrypt.
* CRUD completo de productos.
* Protección de rutas mediante token.
* Manejo de errores HTTP.

---

# Instalación

## 1. Clonar o copiar el proyecto

Ubicar el proyecto en:

```text
C:\wamp64\www\ApiRest
```

---

## 2. Instalar dependencias

```bash
composer install
```

Si es necesario:

```bash
composer require firebase/php-jwt
```

---

## 3. Generar Autoload

```bash
composer dump-autoload
```

---

# Base de Datos

## Crear Base de Datos

```sql
CREATE DATABASE api_jwt;
USE api_jwt;
```

---

## Tabla Usuarios

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```

---

## Tabla Productos

```sql
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL
);
```

---

# Estructura del Proyecto

```text
ApiRest/
│
├── login.php
├── login_form.php
├── registro.php
├── index.php
├── config.php
├── db.php
├── composer.json
├── composer.lock
│
├── vendor/
│
└── src/
    └── AuthService.php
```

---

# Configuración JWT

Archivo:

```php
config.php
```

```php
define(
    'JWT_SECRET_KEY',
    'MiClaveSuperSecretaJWT2026_Abrahan_Tunon_123456789'
);
```

---

# Registro de Usuario

## Interfaz Web

URL:

```text
http://localhost/ApiRest/registro.php
```

Funciones:

* Crear usuarios.
* Verificar existencia del usuario.
* Encriptar contraseñas con `password_hash()`.

---

# Inicio de Sesión

## Interfaz Web

URL:

```text
http://localhost/ApiRest/login_form.php
```

Permite:

* Ingresar usuario y contraseña.
* Validar credenciales mediante `password_verify()`.
* Generar JWT.
* Mostrar el token generado.

---

## Login mediante API

### Endpoint

```http
POST /login.php
```

### Body

```json
{
    "usuario":"admin123",
    "password":"admin123"
}
```

### Respuesta

```json
{
    "token":"eyJ..."
}
```

---

# Autenticación

Para consumir rutas protegidas se debe enviar:

```http
Authorization: Bearer TOKEN
```

Ejemplo:

```http
Authorization: Bearer eyJhbGciOiJIUzI1NiIs...
```

---

# CRUD de Productos

## Obtener Productos

```http
GET /index.php
```

---

## Crear Producto

```http
POST /index.php
```

### Body

```json
{
    "codigo":"A001",
    "producto":"Mouse Gamer",
    "precio":25.50,
    "cantidad":10
}
```

---

## Actualizar Producto

```http
PUT /index.php
```

### Body

```json
{
    "id":1,
    "codigo":"A001",
    "producto":"Mouse Gamer RGB",
    "precio":35.50,
    "cantidad":15
}
```

---

## Eliminar Producto

```http
DELETE /index.php
```

### Body

```json
{
    "id":1
}
```

---

# Seguridad Implementada

## Password Hashing

Las contraseñas se almacenan utilizando:

```php
password_hash(
    $password,
    PASSWORD_BCRYPT
);
```

---

## Verificación de Contraseña

```php
password_verify(
    $password,
    $hash
);
```

---

## JWT

El sistema genera tokens JWT utilizando:

```php
Firebase\JWT\JWT
```

Los tokens contienen:

* Usuario autenticado.
* Fecha de emisión.
* Fecha de expiración.

---

# Manejo de Errores

| Código | Descripción          |
| ------ | -------------------- |
| 200    | Operación exitosa    |
| 201    | Recurso creado       |
| 400    | Solicitud incorrecta |
| 401    | No autorizado        |
| 405    | Método no permitido  |

---

# Pruebas Realizadas

Las pruebas fueron realizadas utilizando Postman para verificar:

* Login exitoso.
* Login fallido.
* Generación de JWT.
* Validación de JWT.
* Creación de productos.
* Consulta de productos.
* Actualización de productos.
* Eliminación de productos.
* Control de errores.

---

# Autor

**Abrahan Tuñon y Francesco Iemma**

Proyecto desarrollado como laboratorio académico para la implementación de una API REST protegida mediante JWT utilizando PHP y MySQL.

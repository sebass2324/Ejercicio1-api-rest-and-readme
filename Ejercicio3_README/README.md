# API REST de Usuarios – PHP & MySQL

Este proyecto implementa una API REST básica en PHP para gestionar usuarios mediante operaciones CRUD (Create, Read, Update y Delete).  
El sistema fue desarrollado para aprender conceptos esenciales de APIs, manejo de peticiones HTTP y conexión con base de datos MySQL usando PDO.

La API permite registrar usuarios, listar registros, actualizar información y eliminar usuarios desde un cliente REST como Postman, Thunder Client o mediante JavaScript.

---

## Screenshot 

[api rest captura](<Captura de pantalla (250).png>)

---

##  Características Principales

- API REST completamente funcional
- Respuestas en formato JSON
- Manejo de errores y validaciones básicas
- CRUD completo sobre tabla `usuarios`
- Conexión segura con PDO
- Código estructurado en archivos `api.php` y `db.php`
- Compatible con XAMPP, WAMP, Laragon o servidor real

---

## Tecnologías Utilizadas

- **PHP 8+**
- **MySQL 5.7 / MariaDB 10+**
- **PDO (PHP Data Objects)**
- **JSON**


---

##  Requisitos del Sistema

- PHP **8.0 o superior**
- MySQL o MariaDB
- Extensiones PHP:
  - `pdo`
  - `pdo_mysql`
  - `json`
- Servidor local como XAMPP, WAMP, Laragon o Apache/Nginx

---

## Instalación

### 1. Clona el repositorio (o mueve tu carpeta al `htdocs`)
```bash
cd C:\xampp\htdocs
git clone https://github.com/tu-usuario/api-rest-php.git

o Ubica el proyecto en XAMPP

Colócalo en:

C:\xampp\htdocs\PWEB_S11_CASADIEGO_DAVID\Ejercicio1_Investigacion\Codigo

### 2. Crear la base de datos
CREATE DATABASE apirest;

### 3. Crear la tabla usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100),
    contacto int,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

### 4. Configurar la conexión (db.php)
$host = "localhost";
$dbname = "apirest";
$username = "root";
$password = "admin123";

### 5. Probar la API desde el navegador

Abre tu archivo HTML:

http://localhost/PWEB_S11_CASADIEGO_DAVID/Ejercicio1_Investigacion/Codigo/index.html


Este archivo contiene botones como:

“Listar usuarios”

“Crear usuario”

“Actualizar usuario”

“Eliminar usuario”

Cada botón hace una petición Fetch API hacia api.php.

Uso de la API (con tu archivo HTML)

Tu archivo HTML hace estas peticiones:

✔ Listar usuarios (GET)

El HTML ejecuta:

GET /api.php

✔ Crear usuario (POST)

El HTML envía JSON como:

{
  "nombres": "Juan Pérez",
  "contacto": "juan@example.com"
}

Actualizar usuario (PUT)
PUT /api.php?id=1


Body desde tu formulario:

{
  "nombres": "Juan Actualizado",
  "contacto": "nuevo@mail.com"
}

✔ Eliminar usuario (DELETE)
DELETE /api.php?id=1


Esto lo hace el HTML mediante un input con el ID del usuario.

Estructura del Proyecto
/Codigo
│── api.php           # Lógica de la API REST
│── db.php            # Conexión a MySQL usando PDO
│── test_api.html        # Interfaz para probar la API desde el navegador
│documento_investigacion.pdf       # Documentación del proyecto
/capturas         # Capturas de la práctica 


## Autor

David Sebastián Casadiego Carrero
Estudiante de Programación Web – PWEB
davidcasadeigo9@gmail.com

##Licencia

Proyecto bajo licencia MIT, libre para usar y modificar.

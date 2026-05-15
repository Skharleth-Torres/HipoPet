# HipoPet 🐾

## Descripción

HipoPet es una tienda online desarrollada para la gestión y venta de productos hipoalergénicos para mascotas. El sistema permite a los usuarios visualizar productos, registrarse, iniciar sesión, añadir productos al carrito y realizar pedidos mediante un sistema de checkout dinámico.

El proyecto fue desarrollado utilizando PHP, MySQL, JavaScript, HTML5 y CSS3, aplicando una estructura MVC simplificada para mejorar la organización y mantenimiento del código.

---

# Características principales

* Registro e inicio de sesión de usuarios
* Catálogo dinámico de productos
* Carrito de compras interactivo
* Checkout con métodos de pago
* Gestión de pedidos
* Persistencia de carrito con LocalStorage
* Diseño moderno y responsive
* Sistema de autenticación de usuarios
* Integración con base de datos MySQL

---

# Tecnologías utilizadas

| Tecnología         | Uso en el proyecto                                 |
| ------------------ | -------------------------------------------------- |
| PHP                | Lógica del sistema y conexión con la base de datos |
| MySQL              | Gestión de la base de datos                        |
| JavaScript         | Funcionalidades dinámicas del carrito y checkout   |
| HTML5              | Estructura del sitio web                           |
| CSS3               | Diseño y estilos visuales                          |
| XAMPP              | Entorno de desarrollo local                        |
| Visual Studio Code | Editor de código                                   |
| MySQL Workbench    | Diseño del modelo de base de datos                 |
| Dia                | Creación del diagrama E/R                          |
| Draw.io            | Diagramas del sistema                              |
| Mermaid            | Diagramas y representación visual                  |
| Git y GitHub       | Control de versiones                               |

---

# Arquitectura del proyecto

El proyecto utiliza una estructura MVC simplificada para organizar el código de manera clara y mantenible.

```text
HIPOPET/
│
├── config/
│   └── conexion.php
│
├── controllers/
│   ├── login.php
│   ├── logout.php
│   └── guardar_pedido.php
│
├── database/
├── docs/
│
├── public/
│   ├── css/
│   ├── js/
│   └── img/
│
├── views/
│   ├── login.php
│   └── registro.php
│
└── index.php
```

---

# Base de datos

La base de datos del sistema está compuesta por las siguientes tablas principales:

* usuario
* producto
* pedido
* detallePedido

Estas tablas permiten gestionar la información de usuarios, productos disponibles y pedidos realizados dentro del sistema.

---

# Instalación del proyecto

## 1. Clonar el repositorio

```bash
git clone https://github.com/Skharleth-Torres/hipopet.git
```

---

## 2. Abrir el proyecto en XAMPP

Mover la carpeta del proyecto a:

```text
C:\xampp\htdocs\
```

---

## 3. Importar la base de datos

1. Abrir phpMyAdmin
2. Crear una base de datos llamada:

```text
hipopet_proyecto
```

3. Importar el archivo SQL ubicado en:

```text
database/
```

---

## 4. Configurar conexión

Editar el archivo:

```text
config/conexion.php
```

Ejemplo:

```php
$host = '127.0.0.1';
$port = '3307';
$dbname = 'hipopet_proyecto';
$username = 'root';
$password = '';
```

---

## 5. Ejecutar el proyecto

Iniciar:

* Apache
* MySQL

Desde XAMPP.

Luego abrir:

```text
http://localhost/HipoPet/
```

---

# Capturas del proyecto

## Página principal

![Página principal](docs/inicio.png)

## Login

![Login](docs/login.png)

## Checkout

![Checkout](docs/checkout.png)

---

# Diagramas desarrollados

* Diagrama Entidad-Relación
* Diagrama de clases
* Diagramas de casos de uso
* Diagrama de flujo de navegación
* Diagrama de Gantt

---

# Trabajos futuros

* Integración con pasarelas de pago reales
* Sistema avanzado de administración
* Historial de pedidos
* Sistema de favoritos
* Optimización responsive para móviles
* Panel administrativo completo
* Filtros avanzados de productos

---

# Control de versiones con Git

## Inicializar repositorio

```bash
git init
```

## Agregar archivos

```bash
git add .
```

## Crear commit

```bash
git commit -m "Versión inicial del proyecto HipoPet"
```

## Conectar con GitHub

```bash
git remote add origin https://github.com/Skharleth-Torres/hipopet.git
```

## Subir proyecto

```bash
git push -u origin main
```

---

# Autor

**Skharleth Torres**

Proyecto académico desarrollado como sistema web de ecommerce para productos hipoalergénicos para mascotas.

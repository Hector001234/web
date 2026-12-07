# Web — Gestión de Productos y Usuarios (Laravel)

Aplicación web desarrollada con **Laravel 13** y **Vite** para el registro y gestión de productos y usuarios mediante arquitectura MVC (`ProductosController`, `UsuarioController`).

## Tecnologías

- PHP ^8.3 & Laravel Framework ^13.0
- Vite
- PHPUnit

## Instalación y configuración

1. Instala las dependencias de PHP y Node.js:

```bash
composer install
npm install
```

2. Configura el entorno y genera la clave de aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

3. Ejecuta las migraciones e inicia el entorno de desarrollo:

```bash
php artisan migrate
composer run dev
```

## Rutas principales

- `GET /producto/nuevo` — Formulario de alta de producto (`productos.create`)
- `POST /producto/guardar` — Registro de producto (`productos.store`)
- `GET /usuario/nuevo` — Formulario de alta de usuario (`usuarios.create`)
- `POST /usuario/guardar` — Registro de usuario (`usuarios.store`)

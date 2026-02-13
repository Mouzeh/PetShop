# PetShop Theme

Tema premium de WordPress para tiendas de mascotas, desarrollado con **Sage 10**, **Acorn**, **Tailwind CSS 4** y **Vite**.

## Requisitos

- **PHP** >= 8.1
- **Node.js** >= 18
- **Composer** >= 2.0
- **WordPress** >= 6.0
- **Docker** (opcional, para desarrollo local)

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Mouzeh/PetShop.git
cd PetShop
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias Node.js

```bash
npm install
```

### 4. Compilar assets

**Para desarrollo (con hot reload):**
```bash
npm run dev
```

**Para producción:**
```bash
npm run build
```

---

## Desarrollo con Docker

Si usas el entorno Docker del proyecto principal:

### 1. Levantar los contenedores

```bash
cd /ruta/al/proyecto/principal
docker-compose up -d
```

### 2. Acceder al sitio

| Servicio | URL |
|----------|-----|
| WordPress | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| Admin WP | http://localhost:8080/wp-admin |

### 3. Limpiar caché de vistas

```bash
docker exec petshop_wp bash -c "rm -rf /var/www/html/wp-content/cache/acorn/framework/views/*"
```

---

## Estructura del Proyecto

```
petshop/
├── app/                          # Lógica PHP
│   ├── Customizer.php            # Opciones del Customizer
│   ├── setup.php                 # Configuración del tema
│   └── View/Composers/App.php    # Variables globales
│
├── resources/
│   ├── views/                    # Plantillas Blade
│   │   ├── layouts/app.blade.php # Layout principal
│   │   ├── sections/             # Header, Footer
│   │   ├── front-page.blade.php  # Página de inicio
│   │   ├── template-*.blade.php  # Plantillas de página
│   │   └── ...
│   │
│   ├── styles/                   # SCSS
│   │   ├── app.scss              # Archivo principal
│   │   ├── _variables.scss       # Variables
│   │   ├── components/           # Componentes
│   │   └── sections/             # Secciones
│   │
│   └── scripts/                  # JavaScript
│       └── app.js
│
├── public/                       # Assets compilados
├── config/                       # Configuración Acorn
├── composer.json
├── package.json
└── vite.config.js
```

---

## Crear Nuevas Páginas

### 1. Crear plantilla

Crea `resources/views/template-mi-pagina.blade.php`:

```blade
{{--
  Template Name: Mi Página
--}}

@extends('layouts.app')

@section('content')
  <section class="mi-seccion">
    <h1>{{ get_theme_mod('mi_titulo', 'Título') }}</h1>
  </section>
@endsection
```

### 2. Agregar al Customizer (opcional)

Edita `app/Customizer.php` y añade los campos.

### 3. Crear estilos

Crea `resources/styles/sections/_mi-pagina.scss` e impórtalo en `app.scss`.

### 4. Compilar y crear página

```bash
npm run build
```

Luego en WordPress: **Páginas > Añadir nueva** > Seleccionar plantilla.

---

## Customizer

Accede a **Apariencia > Personalizar** para editar:

- **Colores**: Primario, secundario, acento
- **Tipografía**: Fuente del sitio
- **Hero**: Título, subtítulo, imagen/video
- **Contacto**: Teléfono, email, dirección
- **Redes Sociales**: Facebook, Instagram, WhatsApp, etc.
- **Páginas**: Nosotros, Contacto

---

## Comandos Útiles

| Comando | Descripción |
|---------|-------------|
| `npm run dev` | Desarrollo con hot reload |
| `npm run build` | Compilar para producción |
| `composer install` | Instalar dependencias PHP |
| `npm install` | Instalar dependencias Node |

---

## Tecnologías

- [Sage 10](https://roots.io/sage/) - Starter theme
- [Acorn](https://roots.io/acorn/) - Framework Laravel para WP
- [Tailwind CSS 4](https://tailwindcss.com/) - Framework CSS
- [Vite](https://vitejs.dev/) - Build tool
- [Blade](https://laravel.com/docs/blade) - Template engine

---

## Autor

Desarrollado por **Rudy Edgardo**

Contacto: rudyedgardo1997@gmail.com

---

## Licencia

Este proyecto es privado. Todos los derechos reservados.

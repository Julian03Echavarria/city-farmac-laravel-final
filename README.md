# City Farmac — Entrega 2 (Laravel 13)

Migración de la aplicación web **City Farmac** a **Laravel 13** utilizando **Blade**, **Vite** y colecciones de datos en memoria (`CatalogoData`) como simulación de base de datos, manteniendo el diseño con Bootstrap y Bootstrap Icons.

## Requisitos
* **PHP** 8.3 o superior
* **Composer** 2.x
* **Node.js** (LTS) y **npm**

## Instalación y ejecución
1. Instalar dependencias de PHP y JavaScript:
   ```bash
   composer install
   npm install
   ```
2. Copiar el archivo de entorno y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Compilar los assets con Vite y levantar el servidor local:
   ```bash
   npm run build
   php artisan serve
   ```
   *(Para trabajar en desarrollo con recarga de assets, podés correr `npm run dev` en otra terminal).*

## Rutas y vistas
Podés consultar el listado completo de rutas registradas ejecutando `php artisan route:list`.

### Sitio público y acceso
| URL | Nombre de ruta | Vista / Función |
| :--- | :--- | :--- |
| `/` | `home` | Inicio con productos destacados |
| `/productos` | `productos.index` | Catálogo con filtros por categoría, subcategoría, marca y orden |
| `/productos/{id}` | `productos.show` | Detalle de producto, calificación, comentarios y formulario de reseña |
| `/contacto` | `contacto` | Formulario de contacto con mensaje flash simulado |
| `/login` | `login` | Inicio de sesión simulado |
| `/registro` | `registro` | Registro de usuario simulado |
| *(Error 404)* | — | `errors.404` con layout público y alerta |

### Panel de administración (`/admin`)
| URL | Nombre de ruta | Vista / Función |
| :--- | :--- | :--- |
| `/admin` | `admin.dashboard` | Dashboard con resumen de secciones |
| `/admin/productos` | `admin.productos.*` | Gestión y formularios de productos |
| `/admin/categorias` | `admin.categorias.*` | Gestión de categorías y subcategorías (`?padre_id=...`) |
| `/admin/marcas` | `admin.marcas.*` | Gestión y formularios de marcas |
| `/admin/comentarios` | `admin.comentarios.*` | Moderación y filtro de comentarios |
| `/admin/usuarios` | `admin.usuarios.*` | Gestión y formularios de usuarios |
| `/admin/perfiles` | `admin.perfiles.*` | Gestión de perfiles y permisos por sección |
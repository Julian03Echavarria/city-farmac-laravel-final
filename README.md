# City Farmac — Entrega 3 (Laravel 13)

Aplicación web **City Farmac** en **Laravel 13** con **Eloquent ORM**, **Blade**, **Vite**, **Bootstrap** y **Bootstrap Icons**, con base de datos persistida (MySQL/MariaDB), ABM del catálogo, moderación de comentarios, control de acceso y sitio público conectado a la base.

## Requisitos
- **PHP** 8.3 o superior
- **Composer** 2.x
- **MySQL** o **MariaDB**
- **Node.js** (LTS) y **npm**

## Instalación y ejecución
1. Instalar dependencias de PHP y JavaScript:
   ```bash
   composer install
   npm install
   ```
2. Copiar el archivo de entorno, configurar las variables `DB_*` según tu motor local y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Revisá en `.env` las variables `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`, y creá previamente la base de datos en MySQL/MariaDB).*
3. Ejecutar las migraciones y el seeder (`DatabaseSeeder`) para poblar perfiles, usuario administrador, categorías/subcategorías, marcas, productos y comentarios:
   ```bash
   php artisan migrate --seed
   ```
   *(Si necesitás reiniciar la base desde cero y volver a sembrarla, podés ejecutar `php artisan migrate:fresh --seed`).*
4. Crear el enlace simbólico del almacenamiento público para las imágenes de productos:
   ```bash
   php artisan storage:link
   ```
5. Compilar los assets con Vite y levantar el servidor local:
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
| `/` | `home` | Inicio con productos visibles/destacados desde la base |
| `/productos` | `productos.index` | Catálogo dinámico con filtros por categoría, subcategoría, marca y criterios de orden |
| `/productos/{id}` | `productos.show` | Detalle del producto, promedio de ranking de comentarios aprobados y listado de reseñas (`404` si no existe o no es visible) |
| `/contacto` | `contacto` | Formulario de contacto |
| `/login` | `login` | Inicio de sesión |
| `/registro` | `registro` | Registro de usuario |
| *(Error 404)* | — | `errors.404` con layout público |

### Panel de administración (`/admin`)
| URL | Nombre de ruta | Vista / Función |
| :--- | :--- | :--- |
| `/admin` | `admin.dashboard` | Dashboard con resumen del panel |
| `/admin/productos` | `admin.productos.*` | ABM de productos con filtros, subida de imagen en disco `public` y baja lógica (`PATCH`) |
| `/admin/categorias` | `admin.categorias.*` | ABM de categorías y subcategorías (`?padre_id=...`) y activación/inactivación (`PATCH`) |
| `/admin/marcas` | `admin.marcas.*` | ABM de marcas con estado y activación/inactivación (`PATCH`) |
| `/admin/comentarios` | `admin.comentarios.*` | Moderación, filtrado y aprobación/desaprobación de comentarios |
| `/admin/usuarios` | `admin.usuarios.*` | Gestión de usuarios y estados |
| `/admin/perfiles` | `admin.perfiles.*` | Gestión de perfiles y secciones habilitadas |
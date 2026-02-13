# Biblioteca - Gestor de Libros

Sistema para gestionar una colección de libros. Creado con Laravel 12, Tailwind CSS y Vite.

## Requisitos

- PHP 8.2 o mayor
- Composer
- Node.js 18+
- MySQL o SQLite
- Git

Verifica que los tengas instalados:
```bash
php -v
composer -v
node -v
npm -v
```

## Instalación

### 1. Clona el repositorio

```bash
git clone https://github.com/Sacj26/Biblioteca_.git
cd Biblioteca_
```

### 2. Instala las dependencias PHP

```bash
composer install
```

Si da problemas de timeout:
```bash
composer install --no-interaction
```

### 3. Instala las dependencias Node

```bash
npm install
```

### 4. Copia el archivo de configuración

```bash
copy .env.example .env
```

Abre `.env` y configura la base de datos:

**Opción 1 - MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=
```

**Opción 2 - SQLite (más simple):**
```env
DB_CONNECTION=sqlite
```

### 5. Genera la clave de la aplicación

```bash
php artisan key:generate
```

### 6. Crea la base de datos

**Si usas MySQL:**
```bash
mysql -u root -e "CREATE DATABASE biblioteca;"
```

**Si usas SQLite:**
No necesitas hacer nada, Laravel la crea automáticamente.

### 7. Ejecuta las migraciones

```bash
php artisan migrate
```

### 8. Carga datos de prueba (opcional)

Crea 100 libros automáticamente:
```bash
php artisan db:seed --class=LibroSeeder
```

### 9. Compila los assets

```bash
npm run build
```

Para desarrollo con auto-recarga:
```bash
npm run dev
```

### 10. Inicia el servidor

```bash
php artisan serve
```

Abre http://localhost:8000

## Uso

- Listado de libros y búsqueda: http://localhost:8000
- Crear libro: http://localhost:8000/libros/crear
- Ver detalles: Haz clic en cualquier libro
- Editar: Desde la página de detalles
- Eliminar: Botón para borrar individual o todos de una vez

La búsqueda funciona por nombre, autor, ISBN, editorial, género y descripción.

## Instalación rápida

Si prefieres todo de una vez sin pasos intermedios:

```bash
composer setup
```

Luego:
```bash
php artisan serve
npm run dev
```

## Soluciona problemas

### PDOException: SQLSTATE[HY000]

La base de datos no existe o tiene credenciales incorrectas. Verifica `.env`:

```bash
php artisan migrate:reset
php artisan migrate --force
```

### Error 1071 - Specified key was too long

Pasa con MySQL antiguo en Windows. Edita `database/migrations/2026_02_12_172153_add_complete_fields_to_libro_table.php`:

Cambia `$table->string('isbn', 13)` por `$table->string('isbn', 30)`

Luego:
```bash
php artisan migrate:reset
php artisan migrate
```

### CSS/JS no cargan - Vite manifest not found

Compila los assets:
```bash
npm run build
```

O para desarrollo:
```bash
npm run dev
```

### Class not found

Actualiza el autoloader:
```bash
composer dump-autoload
php artisan migrate:fresh
```

### Permisos denegados (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
chmod -R 775 database
```

## Comandos útiles

Resetear la base de datos y cargar datos de prueba:
```bash
php artisan migrate:fresh --seed
```

Ver todas las rutas:
```bash
php artisan route:list
```

Limpiar caché:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

Consola interactiva:
```bash
php artisan tinker
```

Dentro de tinker puedes usar:
```php
App\Models\libro::count()
App\Models\libro::first()
```

Ejecutar tests:
```bash
php artisan test
```

## Estructura del proyecto

```
Biblioteca_/
├── app/
│   ├── Models/libro.php
│   └── Http/Controllers/libro_controller.php
├── database/
│   ├── migrations/
│   ├── seeders/LibroSeeder.php
│   └── factories/LibroFactory.php
├── resources/
│   ├── views/libros/
│   │   ├── leer.blade.php
│   │   ├── crear.blade.php
│   │   ├── actualizar.blade.php
│   │   └── detalles.blade.php
│   ├── css/app.css
│   └── js/app.js
├── routes/web.php
├── .env
├── composer.json
└── package.json
```

## Producción

Antes de poner en producción:

```bash
# Cambiar en .env
APP_DEBUG=false
APP_ENV=production

# Generar nueva clave
php artisan key:generate

# Compilar
composer install --optimize-autoloader --no-dev
npm run build

# Cache
php artisan config:cache
```

## Licencia

MIT

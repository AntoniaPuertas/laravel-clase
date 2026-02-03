# Sistema de Gestión de Usuarios

Aplicación web desarrollada con Laravel 11 para la gestión completa de usuarios.

## Requisitos Previos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- Base de datos (MySQL, PostgreSQL, SQLite, etc.)
- GIT (opcional)

## Instalación

### Paso 1: Instalar dependencias de PHP
```bash
composer install
```

### Paso 2: Instalar dependencias de Node.js
```bash
npm install
```

### Paso 3: Configurar variables de entorno
```bash
cp .env.example .env
```

Luego edita el archivo `.env` y configura tu base de datos:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_usuarios
DB_USERNAME=root
DB_PASSWORD=
```

### Paso 4: Generar clave de la aplicación
```bash
php artisan key:generate
```

### Paso 5: Crear las tablas en la base de datos
```bash
php artisan migrate
```

### Paso 6: (Opcional) Poblar con datos de prueba
```bash
php artisan db:seed
```

## Inicio del Servidor

### Opción 1: Servidor de desarrollo de Laravel
```bash
php artisan serve
```
La aplicación estará disponible en: `http://localhost:8000`

### Opción 2: Con Live Reload (en otra terminal)
```bash
npm run dev
```

## Rutas Disponibles

El proyecto incluye un sistema CRUD completo de usuarios con las siguientes rutas:

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/usuarios` | Listar todos los usuarios |
| GET | `/usuarios/create` | Formulario para crear usuario |
| POST | `/usuarios` | Guardar nuevo usuario |
| GET | `/usuarios/{id}` | Ver detalles de un usuario |
| GET | `/usuarios/{id}/edit` | Formulario para editar usuario |
| PUT/PATCH | `/usuarios/{id}` | Actualizar usuario |
| DELETE | `/usuarios/{id}` | Eliminar usuario |

## Ver todas las rutas
```bash
php artisan route:list
```

## Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/     # Controladores
│   └── Requests/        # Form Requests (validación)
├── Models/              # Modelos Eloquent
└── Providers/           # Service Providers

database/
├── migrations/          # Migraciones de BD
├── seeders/             # Seeders (datos de prueba)
└── factories/           # Factories (generadores de datos)

resources/
├── css/                 # Estilos CSS
├── js/                  # Scripts JavaScript
└── views/               # Vistas Blade

routes/
├── web.php              # Rutas web
└── console.php          # Comandos personalizados
```

## Comandos Útiles

```bash
# Ver todas las rutas
php artisan route:list

# Crear una migración nueva
php artisan make:migration nombre_migracion

# Crear un controlador
php artisan make:controller NombreController

# Crear un modelo
php artisan make:model NombreModelo

# Ejecutar migraciones pendientes
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Revertir todas las migraciones
php artisan migrate:reset

# Revertir y ejecutar todas las migraciones
php artisan migrate:refresh

# Ejecutar tests
php artisan test

# Limpiar cache
php artisan cache:clear
php artisan config:clear
```

## Apagar el Servidor

Para detener el servidor de desarrollo, presiona:
```
Ctrl + C
```

## Desarrollo

Este proyecto está configurado con:
- **Backend**: Laravel 11
- **Frontend**: Vite + JavaScript
- **Estilos**: AdminLTE 3 CSS Framework
- **Testing**: Pest PHP

## Licencia

Este proyecto se distribuye bajo la licencia MIT.

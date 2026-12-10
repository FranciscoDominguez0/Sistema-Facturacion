# VigiFact — Sistema de Facturación

Aplicación de facturación y ventas para PYME (Panamá): emisión de facturas, clientes, productos, impuestos, gastos, usuarios/roles y dashboard, con PDF de factura y envío por correo.

## Stack

- **Laravel 13** (PHP 8.3+)
- **Livewire 3 + Volt** con **Blade** y **Tailwind CSS**
- **PostgreSQL** (producción y tests)
- **Spatie Laravel Permission** para roles y permisos
- **Browsershot** (Chromium/Puppeteer) para el PDF de facturas
- **Vite** para los assets

## Requisitos

- PHP 8.3+ con extensiones `pdo_pgsql`, `gd`, `intl`, `zip`, `bcmath`
- Composer
- Node.js 20+ y npm
- PostgreSQL 15+
- (Opcional) Docker + Docker Compose

## Puesta en marcha

```bash
composer install
cp .env.example .env
php artisan key:generate

# Configura DB_* y MAIL_* en .env
php artisan migrate
php artisan db:seed          # datos demo; o solo AdminUserSeeder + EmpresaSeeder

npm install
npm run build

php artisan serve
php artisan queue:work   # en otra terminal: envía los correos en segundo plano
```

Con Docker:

```bash
docker compose up -d --build
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm install && docker compose exec app npm run build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
```

La guía de despliegue completa está en [`instrucciones_despliegue.md`](instrucciones_despliegue.md).

## Correo (facturas y recuperación de contraseña)

El envío usa el SMTP configurado en `.env` (`MAIL_*`).

- **Desarrollo**: `docker compose up -d mailpit` levanta un buzón local. Usa `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025` y revisa los correos en <http://127.0.0.1:8025>.
- **Producción**: configura tu SMTP real (`MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`).
- Si `MAIL_MAILER=log`, los correos **no se envían**: solo se escriben en el log.

## Colas (correos)

Los correos de factura y de restablecimiento de contraseña se encolan (`QUEUE_CONNECTION=database`) para que la interfaz responda al instante. Necesitan un worker:

- **Local:** `php artisan queue:work` (o `php artisan queue:listen` mientras desarrollas).
- **Docker:** Supervisor, dentro del contenedor `app`, ejecuta Apache y el worker de colas (`docker/supervisor/supervisord.conf`).
- Si el worker no está corriendo, los correos quedan pendientes en la tabla `jobs` y no salen.

## PDF de facturas

En Docker, Chromium y Node ya vienen en la imagen. En local (Windows/macOS) puedes indicar las rutas en `.env`:

```env
BROWSERSHOT_CHROME_PATH=
BROWSERSHOT_NODE_BINARY=
BROWSERSHOT_NPM_BINARY=
```

## Tests

Los tests usan PostgreSQL (base `facturacion_test`, ver `phpunit.xml`):

```bash
php artisan test
```

## Estructura

- `app/Models` — dominio (Factura, Cliente, Producto, Impuesto, Gasto, Empresa, User)
- `app/Services` — lógica de negocio (FacturaService, FacturaPdfService, ReporteService…)
- `app/Livewire` + `resources/views/livewire` — pantallas
- `app/Policies` + `database/seeders/PermisosSeeder.php` — autorización
- `database/migrations` `database/seeders` `tests`

## Seguridad

- No hay registro público: las cuentas las crea un administrador.
- Autorización por capacidad (`can:modulo.accion`), nunca por nombre de rol en la lógica.
- Logout solo por `POST` y middleware que evita volver atrás a páginas autenticadas tras cerrar sesión.

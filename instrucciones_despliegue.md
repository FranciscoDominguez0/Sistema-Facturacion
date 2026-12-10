# Guía de Despliegue en Servidor de Producción

Esta guía detalla los pasos exactos para subir y poner en marcha el Sistema de Facturación en un servidor real (VPS o dedicado) utilizando la infraestructura de Docker que hemos configurado.

> [!IMPORTANT]
> Asegúrate de tener instalado **Docker** y **Docker Compose** en tu servidor antes de comenzar.

---

## 1. Subir el código al servidor

Tienes dos opciones principales para llevar el código a tu servidor:

**Opción A (Recomendada): Usar Git**
1. Sube tu código a un repositorio privado (GitHub, GitLab, Bitbucket).
2. En tu servidor, clona el repositorio:
   ```bash
   git clone https://github.com/tu-usuario/sistema-facturacion.git /var/www/facturacion
   cd /var/www/facturacion
   ```

**Opción B: Copiar los archivos directamente**
Usa SCP, SFTP o rsync para copiar toda la carpeta del proyecto a tu servidor, omitiendo las carpetas `node_modules` y `vendor`.

---

## 2. Configurar las variables de entorno

El archivo `.env` es el corazón de la configuración y **no debe subirse al repositorio**. Debes crearlo en el servidor:

```bash
cp .env.example .env
```

Abre el archivo `.env` con un editor (como `nano .env`) y ajusta las siguientes variables críticas para producción:

```env
APP_NAME="Vigifact"
APP_ENV=production          # MUY IMPORTANTE: Cambiar de local a production
APP_KEY=                    # Lo generaremos en el paso 4
APP_DEBUG=false             # MUY IMPORTANTE: Apagar para evitar exponer errores
APP_URL=https://tu-dominio.com

# Configuración de Base de Datos (coincidente con compose.yaml)
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=Sistema-Facturacion
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña_super_segura

# Correo saliente (facturas al cliente y recuperación de contraseña)
MAIL_MAILER=smtp
MAIL_HOST=smtp.tudominio.com
MAIL_PORT=587
MAIL_USERNAME=no-reply@tudominio.com
MAIL_PASSWORD=tu_password_smtp
MAIL_FROM_ADDRESS=no-reply@tudominio.com
MAIL_FROM_NAME="${APP_NAME}"
```

> [!IMPORTANT]
> Sin un SMTP válido, los correos de factura y de reseteo de contraseña no salen. El servicio `mailpit` de `compose.yaml` es solo para desarrollo (captura correos en `http://127.0.0.1:8025`); en producción usa el SMTP real y no lo necesitas.

---

## 3. Levantar los contenedores

Una vez configurado el `.env`, usaremos Docker Compose para construir la imagen (la cual instalará PHP, Nginx, Node.js y Puppeteer de forma automática) y levantar los servicios.

Ejecuta el siguiente comando en la raíz del proyecto:

```bash
docker compose up -d --build
```
*Nota: La primera vez tardará un par de minutos mientras descarga las imágenes de Linux y compila las dependencias.*

Dentro del contenedor `app`, **Supervisor** levanta Apache y el **worker de colas** (ver `docker/supervisor/supervisord.conf`), que envía en segundo plano los correos de facturas y de restablecimiento de contraseña. Si el worker está caído, Supervisor lo reinicia; si no hay worker, esos correos quedan pendientes en la tabla `jobs`.

---

## 4. Instalar Dependencias y Compilar (Primer Uso)

Como acabas de clonar el código desde Git, necesitas descargar las librerías de PHP (Composer) y compilar tus estilos y Javascript (Vite/Tailwind). Ejecuta estos dos comandos:

```bash
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm install
docker compose exec app npm run build
```

---

## 5. Inicializar Laravel

Con las librerías instaladas, procedemos a preparar la base de datos y la seguridad:

**Generar la clave de encriptación:**
```bash
docker compose exec app php artisan key:generate
```

**Crear las tablas en la base de datos:**
```bash
docker compose exec app php artisan migrate --force
```

*(Opcional) Para crear únicamente el usuario Administrador y la configuración inicial de la empresa (sin datos basura ni facturas demo):*
```bash
docker compose exec app php artisan db:seed --class=AdminUserSeeder
docker compose exec app php artisan db:seed --class=EmpresaSeeder
```

**Crear el enlace simbólico para las imágenes (Logos y Avatares):**
```bash
docker compose exec app php artisan storage:link
```

---

## 5. Optimización para Producción (Caché)

Para que el sistema vuele 🚀, debes cachear las rutas, vistas y configuraciones. Ejecuta este comando maestro:

```bash
docker compose exec app php artisan optimize
```

> [!TIP]
> Si en el futuro modificas tu archivo `.env`, deberás correr `docker compose exec app php artisan optimize:clear` para que tome los cambios.

---

## 6. Configurar Nginx Proxy Manager / Dominio

Como usas **Nginx Proxy Manager (NPM)** con interfaz gráfica, la configuración es muy sencilla porque NPM actúa como intermediario HTTP. La aplicación corre con **Apache** dentro del contenedor y escucha en el puerto **80**; el `compose.yaml` no publica ese puerto en el host, NPM llega al contenedor por la red `npm_network`.

En tu Nginx Proxy Manager, configura tu dominio así:

- **Scheme:** `http`
- **Forward Hostname / IP:** `vigifact_app` (nombre del contenedor) o la IP del servidor
- **Forward Port:** `80`

> [!IMPORTANT]
> Recuerda ir a la pestaña **SSL** en tu Nginx Proxy Manager, seleccionar "Request a new SSL Certificate" y activar "Force SSL". Puppeteer y muchas funciones web modernas requieren HTTPS para funcionar correctamente.

---

## 📝 Resumen de Mantenimiento

- **Ver logs del sistema (web + worker):** `docker compose logs -f app`
- **Estado de los procesos internos:** `docker compose exec app supervisorctl status`
- **Reiniciar solo el worker de correos:** `docker compose exec app supervisorctl restart queue-worker`
- **Apagar el sistema:** `docker compose down`
- **Reiniciar el sistema:** `docker compose restart`

### Actualizar el sistema después de un `git pull`

Ejecuta en el servidor, desde la carpeta del proyecto:

```bash
# 1. Traer los cambios
git pull

# 2. Recrear el contenedor (--build recompila la imagen si cambió el Dockerfile).
#    --remove-orphans borra el antiguo contenedor vigifact_worker de despliegues previos.
docker compose down --remove-orphans
docker compose up -d --build

# 3. Dependencias PHP y assets
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm install
docker compose exec app npm run build

# 4. Base de datos y cachés
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize

# 5. Reiniciar el worker para que cargue el código nuevo (mantiene la cola)
docker compose exec app supervisorctl restart queue-worker

# 6. Comprobar que Apache y el worker están corriendo
docker compose exec app supervisorctl status
docker compose logs -f app
```

> [!IMPORTANT]
> Si el `.env` cambió, ejecuta `docker compose exec app php artisan optimize:clear` antes de `optimize`.
> El worker de colas mantiene el código en memoria: reinícialo tras cada despliegue o los correos seguirán saliendo con la versión anterior.

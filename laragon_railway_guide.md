# Guía de Instalación y Despliegue: Ebooks en Laragon y Railway

El proyecto está completo y listo en tu equipo. He configurado todo para que funcione perfectamente con tu entorno **Laragon** y esté preparado para su despliegue en **Railway**. Además, tienes un archivo ZIP empaquetado en tu entorno (`c:\laragon\www\gigitals\gigitals-ebooks.zip`).

A continuación tienes los pasos detallados para ambos entornos.

---

## 💻 1. Entorno Local (Laragon en tu Notebook)

Tu proyecto ya fue creado en `c:\laragon\www\gigitals\ebooks`, lo que significa que Laragon generará automáticamente el dominio local `http://ebooks.test` (dependiendo de la configuración del Auto-VirtualHost de tu Laragon).

### Paso 1: Configurar el archivo `.env`
1. Ve a la carpeta del proyecto en Laragon: `c:\laragon\www\gigitals\ebooks`.
2. Duplica el archivo `.env.example` y renómbralo a `.env` (si no lo has hecho ya).
3. Abre el `.env` y configura la base de datos para que apunte a tu MySQL de Laragon:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ebooks  # O el nombre que prefieras
   DB_USERNAME=root
   DB_PASSWORD=        # Por defecto Laragon no tiene password, déjalo vacío
   ```

### Paso 2: Crear la Base de Datos
1. Abre **HeidiSQL** (o phpMyAdmin/DBeaver) desde el botón "Database" en Laragon.
2. Crea una base de datos nueva con el nombre que pusiste en el `.env` (ej. `ebooks`).

### Paso 3: Inicializar el Proyecto
Abre la terminal de Laragon (botón **Terminal**) y ejecuta:

```bash
# Navegar a la carpeta del proyecto
cd c:\laragon\www\gigitals\ebooks

# Instalar las librerías de PHP
composer install

# Generar la llave de la aplicación en el .env
php artisan key:generate

# Correr las migraciones (creará las tablas de usuarios y passwords)
php artisan migrate

# Instalar dependencias del front-end (ya usamos Vite)
npm install

# Compilar los archivos de Tailwind CSS y JS para desarrollo
npm run build
```

Una vez que hagas esto, podrás abrir en tu navegador local la URL:
👉 **http://ebooks.test** (o iniciar el servidor a mano con `php artisan serve`).

---

## 🚂 2. Despliegue a Producción (Hosting en Railway)

He añadido la configuración precisa para que Railway entienda que es un proyecto de Laravel y lo compile sin errores (`nixpacks.toml` + `railway.json`).

### ¿Cómo implementarlo?

#### Opción Recomendada: A través de GitHub
1. Inicia sesión en tu cuenta de GitHub y crea un nuevo repositorio llamado `gigitals-ebooks` (o como prefieras).
2. Sube los archivos desde la terminal de Laragon:
   ```bash
   cd c:\laragon\www\gigitals\ebooks
   git init
   git add .
   git commit -m "Mi primer commit - Proyecto Ebooks"
   git branch -M main
   # Reemplaza la URL por la tuya de GitHub
   git remote add origin https://github.com/TU-USUARIO/gigitals-ebooks.git
   git push -u origin main
   ```
3. Ve a **[Railway.app](https://railway.app)** e inicia sesión.
4. Clic en **New Project** → **Deploy from GitHub repo**.
5. Selecciona el repositorio que acabas de subir.

#### Agregar Base de Datos en Railway
1. Estando dentro del panel de proyecto en Railway, presiona el botón **+ New** o haz clic derecho en el lienzo.
2. Selecciona **Database** → **Add MySQL**.
3. Railway creará automáticamente las variables necesarias (`MYSQLHOST`, `MYSQLUSER`, etc.).

#### Variables de Entorno (`.env`) en Railway
1. Selecciona el cuadro de tu app de Laravel.
2. Ve a la pestaña **Variables**.
3. Añade en **Raw editor** lo siguiente:

   ```env
   APP_NAME="Gigitals Ebooks"
   APP_ENV=production
   # Genera una key con `php artisan key:generate --show` en local y pégala aquí:
   APP_KEY=base64:TU_KEY_AQUI

   APP_DEBUG=false
   # (Opcional, en Railway a veces se gestiona solo)
   APP_URL=https://tu-dominio-railway.up.railway.app

   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   ```

Una vez puestas, Railway automáticamente redistribuirá la aplicación, correrá el comando `php artisan migrate --force` que configuré en `railway.json` y expondrá tu sitio web en internet.

> **¡Listo!** Como la aplicación genera el PDF por el método _Stream_, no sufrirás problemas de persistencia de archivos en Railway cuando se formatea el sistema de archivos del contenedor en cada despliegue.

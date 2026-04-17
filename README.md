# 📖 Gigitals Ebooks — Laravel + DOMPDF

Aplicación web Laravel para distribución de ebooks digitales con **PDF personalizado por usuario** y marca de agua dinámica.

---

## 🚀 Stack Tecnológico

| Tecnología | Versión |
|---|---|
| **Laravel** | 10.x |
| **PHP** | 8.2+ |
| **Autenticación** | Laravel Breeze (Blade) |
| **Generación PDF** | barryvdh/laravel-dompdf |
| **Frontend** | Blade + Tailwind CSS + Vite |
| **Base de datos** | MySQL |

---

## 📁 Estructura del Proyecto (archivos clave)

```
ebooks/
├── app/
│   └── Http/Controllers/
│       └── EbookController.php          # Controlador principal del ebook
├── resources/views/
│   ├── dashboard.blade.php              # Panel del usuario
│   ├── layouts/
│   │   ├── app.blade.php                # Layout principal
│   │   └── navigation.blade.php         # Navegación (con "Mi Ebook")
│   └── ebooks/
│       ├── mi-ebook.blade.php           # Página de info + descarga
│       └── pdf-content.blade.php        # Template del PDF con watermark
├── routes/
│   └── web.php                          # Rutas (incluye /mi-ebook)
├── railway.json                         # Config Railway
├── nixpacks.toml                        # Build config Railway
├── Procfile                             # Start command
└── .env.example                         # Variables de entorno
```

---

## 🔑 Funcionalidades

### Autenticación (Breeze)
- Registro con nombre, email y contraseña
- Login / Logout
- Recuperación de contraseña
- Edición de perfil

### Ebook con Watermark
- Ruta protegida `/mi-ebook` (requiere login)
- Generación de PDF al momento de la descarga (**no se almacena en disco**)
- Marca de agua diagonal: `Uso personal — email@usuario.com`
- Pie de página en cada página con el email
- Portada personalizada con nombre y email del usuario
- Aviso legal con ID único de documento

---

## 🖥️ Instalación Local

### Requisitos
- PHP 8.2+
- Composer
- MySQL
- Node.js 18+

### Pasos

```bash
# 1. Clonar o descomprimir el proyecto
cd ebooks

# 2. Instalar dependencias PHP
composer install

# 3. Copiar y configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar la base de datos en .env
#    DB_DATABASE=ebooks
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Ejecutar migraciones
php artisan migrate

# 6. Instalar dependencias frontend y compilar
npm install
npm run build

# 7. Levantar el servidor
php artisan serve
```

Visita: `http://localhost:8000`

---

## 🚂 Deploy en Railway

### Opción 1: Deploy desde GitHub (recomendado)

1. **Sube el proyecto a un repo GitHub**
   ```bash
      git init
         git add .
            git commit -m "Initial commit - Gigitals Ebooks"
               git branch -M main
                  git remote add origin https://github.com/tu-usuario/ebooks.git
                     git push -u origin main
                        ```

                        2. **Crea un proyecto en [Railway](https://railway.app)**
                           - Click en **"New Project"**
                              - Selecciona **"Deploy from GitHub repo"**
                                 - Conecta tu repositorio

                                 3. **Agrega una base de datos MySQL**
                                    - En el dashboard del proyecto, click **"+ New"** → **"Database"** → **"MySQL"**
                                       - Railway automáticamente inyecta las variables `MYSQL_*`

                                       4. **Configura las variables de entorno**
                                          En la pestaña **Variables** de tu servicio, agrega:

                                             ```env
                                                APP_NAME=Gigitals Ebooks
                                                   APP_ENV=production
                                                      APP_KEY=base64:GENERAR_CON_php_artisan_key:generate
                                                         APP_DEBUG=false
                                                            APP_URL=https://tu-app.up.railway.app

                                                               DB_CONNECTION=mysql
                                                                  DB_HOST=${{MySQL.MYSQLHOST}}
                                                                     DB_PORT=${{MySQL.MYSQLPORT}}
                                                                        DB_DATABASE=${{MySQL.MYSQLDATABASE}}
                                                                           DB_USERNAME=${{MySQL.MYSQLUSER}}
                                                                              DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
                                                                                 ```

                                                                                    > **Tip:** Para generar APP_KEY localmente ejecuta:
                                                                                       > ```bash
                                                                                          > php artisan key:generate --show
                                                                                             > ```
                                                                                                > Y copia el valor generado.

                                                                                                5. **Genera el dominio**
                                                                                                   - En **Settings** → **Networking** → **Generate Domain**
                                                                                                      - Actualiza `APP_URL` con el dominio generado

                                                                                                      6. **¡Listo!** Railway detecta `nixpacks.toml` y:
                                                                                                         - Instala PHP 8.2 con extensiones
                                                                                                            - Ejecuta `composer install`
                                                                                                               - Compila assets con `npm run build`
                                                                                                                  - Cachea config/rutas/vistas
                                                                                                                     - Ejecuta migraciones al arrancar

                                                                                                                     ---

                                                                                                                     ### Opción 2: Deploy con Railway CLI

                                                                                                                     ```bash
                                                                                                                     # Instalar Railway CLI
                                                                                                                     npm install -g @railway/cli

                                                                                                                     # Login
                                                                                                                     railway login

                                                                                                                     # Inicializar proyecto
                                                                                                                     railway init

                                                                                                                     # Agregar MySQL
                                                                                                                     railway add --plugin mysql

                                                                                                                     # Deploy
                                                                                                                     railway up
                                                                                                                     ```

                                                                                                                     ---

                                                                                                                     ## 🛡️ Rutas del Sistema

                                                                                                                     | Ruta | Método | Middleware | Descripción |
                                                                                                                     |---|---|---|---|
                                                                                                                     | `/` | GET | — | Página de bienvenida |
                                                                                                                     | `/register` | GET/POST | guest | Registro |
                                                                                                                     | `/login` | GET/POST | guest | Login |
                                                                                                                     | `/dashboard` | GET | auth | Panel del usuario |
                                                                                                                     | `/mi-ebook` | GET | auth | Info del ebook + botón descarga |
                                                                                                                     | `/mi-ebook/download` | GET | auth | Genera y sirve el PDF |
                                                                                                                     | `/profile` | GET/PATCH/DELETE | auth | Perfil del usuario |
                                                                                                                     | `/logout` | POST | auth | Cerrar sesión |

                                                                                                                     ---

                                                                                                                     ## 📝 Notas Técnicas

                                                                                                                     - **El PDF nunca se guarda en disco.** Se genera al momento con `$pdf->stream()` y se envía directo al navegador.
                                                                                                                     - **Cada PDF es único** — contiene el email del usuario como watermark, en el pie de página, en la portada y en la sección legal.
                                                                                                                     - **La marca de agua** es un div CSS con `position: fixed` y rotación, que DOMPDF repite en todas las páginas.
                                                                                                                     - **El proyecto usa Vite** para compilar assets (Tailwind CSS + Alpine.js via Breeze).

                                                                                                                     ---

                                                                                                                     ## 📦 Para descargar como ZIP

                                                                                                                     ```bash
                                                                                                                     # Desde la raíz del proyecto (excluir vendor y node_modules)
                                                                                                                     # En Windows PowerShell:
                                                                                                                     Compress-Archive -Path * -DestinationPath ../gigitals-ebooks.zip -Force

                                                                                                                     # En Linux/Mac:
                                                                                                                     zip -r ../gigitals-ebooks.zip . -x "vendor/*" "node_modules/*" ".git/*"
                                                                                                                     ```

                                                                                                                     ---

                                                                                                                     ## 📄 Licencia

                                                                                                                     Proyecto privado — © 2026 Gigitals. Todos los derechos reservados.
                                                                                                                     
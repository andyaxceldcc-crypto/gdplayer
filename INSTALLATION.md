# 🎬 AndyAxcel — Proxy de Video en PHP y API de Re-streaming

🚀 Un proxy de video en PHP autoalojado, modular y seguro para reproducir contenido desde fuentes remotas como Google Drive, Google Photos, TikTok y más.

## 📖 Descripción general

**AndyAxcel** es un sistema de re-streaming y proxy de video basado en PHP y cURL, pensado para reproducir contenido desde fuentes remotas en tu web sin hacer *hot-linking* directo, protegiendo la privacidad y evitando límites de ancho de banda del origen.

* **Requisitos y base técnica:** PHP ≥ 8.1 con `declare(strict_types=1)`, autoloading por Composer (PSR-4), cURL y calidad verificada con PHPStan nivel 6.
* **Arquitectura:** Sin framework, con soporte de plugins y temas para extender funciones sin tocar el núcleo.
* **Base de datos:** Constructor de consultas orientado a PDO con bindings y soporte automático de comillas invertidas en identificadores.

## 🧩 Funciones principales

* **Proxy y re-streaming desde:**
  * Google Drive (`drive.google.com`)
  * Google Photos (`photos.google.com`)
  * TikTok (`tiktok.com`)
  * MediaFire, Dropbox y otros orígenes con streaming directo
* **Sistema de plugins y temas:** agrega nuevas funciones manteniendo la separación con el código base y usando namespaces PSR-4.
* **Seguridad y PDO:** consultas preparadas con bindings para prevenir inyección SQL.
* **Proxy cURL dinámico:** cabeceras personalizadas, peticiones por rangos (*byte-range*) y paso de `Content-Type`, compatible como backend para reproductores como **JW Player** o **Plyr**.

## ⚡ Cómo funciona el proxy

1. El usuario abre el reproductor mediante una ruta como `/embed/` o `/download/`.
2. PHP usa cURL para **obtener los datos del video** desde la fuente externa.
3. El script devuelve las **cabeceras de transmisión** (`Content-Type`, `Range`, etc.) según lo que pida el cliente.
4. El reproductor recibe y muestra el video como si estuviera alojado localmente.

## 🔒 Seguridad

* Sin caché de video por defecto.
* Opción para limitar el acceso del proxy a dominios específicos.
* Limpieza de cabeceras `Referer` para evitar que el sitio de origen detecte tu dominio.
* Compatible con HTTPS y reproducción parcial por rangos (*byte-range*).

---

## 🛠️ Guía de Instalación en Servidor Web (Nginx, Apache y LiteSpeed)

Por razones de seguridad y para un enrutamiento correcto, **el directorio `public` debe configurarse como el Document Root (directorio raíz)**.

### 1. Nginx

Para Nginx, debes apuntar la directiva `root` al directorio `public` e incluir el archivo de configuración personalizado ubicado en `resources/nginx/nginx.conf` dentro del bloque `server` de tu dominio.

> **Importante:**
> - Si `resources/nginx/nginx.conf` no está disponible, renombra `resources/nginx/nginx.conf.example` a `nginx.conf`.
> - Ajusta las rutas de directorio definidas en `nginx.conf` para que coincidan con el directorio real de tu sitio en el servidor.
> - Si deseas personalizar la configuración generada de Nginx según tus necesidades específicas, puedes editar directamente el archivo de plantilla en `includes/templates/widget/nginx.conf.twig`.

#### Ejemplo de bloque `server` en Nginx:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    
    # OBLIGATORIO: Apuntar a la carpeta public
    root /path/to/yoursite.com/public;
    index index.php index.html index.htm;

    # OBLIGATORIO: Incluir el archivo de configuración de Nginx del proyecto
    include /path/to/yoursite.com/resources/nginx/nginx.conf;

    # Manejo de PHP-FPM
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock; # Ajusta según tu versión de PHP
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Denegar el acceso a archivos ocultos como .htaccess o .git
    location ~ /\. {
        deny all;
    }
}
```

#### Pasos:
1. Abre el archivo de configuración del bloque `server` de Nginx para tu dominio (normalmente ubicado en `/etc/nginx/sites-available/yourdomain.com`).
2. Configura la directiva `root` para que apunte al directorio `/path/to/yoursite.com/public`.
3. Agrega la línea `include /path/to/yoursite.com/resources/nginx/nginx.conf;` dentro del bloque `server { ... }`. Asegúrate de que la ruta sea absoluta y correcta.
4. Prueba la configuración de Nginx ejecutando:
   ```bash
   sudo nginx -t
   ```
5. Recarga Nginx para aplicar los cambios:
   ```bash
   sudo systemctl reload nginx
   ```

### 2. Apache

Apache utiliza automáticamente el archivo `.htaccess` incluido en el directorio `public` para manejar la reescritura de URLs y las reglas básicas de seguridad. Solo necesitas crear un VirtualHost y apuntar el `DocumentRoot` al directorio `public`.

#### Ejemplo de VirtualHost en Apache:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    
    # OBLIGATORIO: Apuntar a la carpeta public
    DocumentRoot "/path/to/yoursite.com/public"

    <Directory "/path/to/yoursite.com/public">
        Options -Indexes +FollowSymLinks +MultiViews
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/andyaxcel_error.log
    CustomLog ${APACHE_LOG_DIR}/andyaxcel_access.log combined
</VirtualHost>
```

#### Pasos:
1. Asegúrate de que los módulos `mod_rewrite` y `mod_headers` estén habilitados:
   ```bash
   sudo a2enmod rewrite headers
   ```
2. Crea o edita el archivo VirtualHost de Apache (por ejemplo, en `/etc/apache2/sites-available/yourdomain.com.conf`).
3. Configura `DocumentRoot` y la ruta de `<Directory>` para que apunten a `/path/to/yoursite.com/public`.
4. Asegúrate de que `AllowOverride All` esté configurado dentro del bloque `<Directory>` para que el `.htaccess` dentro de `public` se aplique.
5. Reinicia Apache:
   ```bash
   sudo systemctl restart apache2
   ```

### 3. LiteSpeed Web Server (LSWS) / OpenLiteSpeed

LiteSpeed soporta de forma nativa las reglas `.htaccess` de Apache:

1. Inicia sesión en la **LiteSpeed WebAdmin Console** (normalmente en el puerto 7080).
2. Ve a **Virtual Hosts** > **Selecciona tu Virtual Host** > pestaña **General**.
3. En la sección **Base**, configura **Document Root** apuntando a `/path/to/yoursite.com/public`.
4. Ve a la pestaña **Rewrite** y configura:
   - **Enable Rewrite**: `Yes`
   - **Auto Load from .htaccess**: `Yes`
5. Realiza un **Graceful Restart** de LiteSpeed para aplicar los cambios.

### 4. Migración / Actualización de la Base de Datos

1. Abre tu navegador y ve a: `http://yourdomain.com/web-migrate.php`
2. Haz clic en el botón **'Start Database Migration'**.
3. Espera a que se ejecute el proceso y aparezca la alerta de finalización.
4. Haz clic en el botón **'Done'** para terminar.

---

## 🧠 Hoja de ruta

* [ ] Soporte para extractores de YouTube y Vimeo
* [ ] Compatibilidad con tasa de bits adaptativa (HLS/DASH)
* [ ] Middleware de autenticación para endpoints del proxy
* [ ] Integración de caché en Redis para tokens de transmisión

## 👥 Contribuir

Haz un *fork* del repositorio, crea una rama nueva y envía un *Pull Request*. Asegúrate de que tu código siga los estándares **PSR-12** y **PSR-4**.

## 📝 Licencia

Este proyecto es software de código abierto bajo la licencia **Apache License 2.0**.

*Proyecto adaptado bajo el nombre **AndyAxcel**.*

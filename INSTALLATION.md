# Web Server Installation Guide (Nginx, Apache, & LiteSpeed)

This document describes the web server configuration steps to run the application. For security reasons and proper routing, **the `public` directory must be set as the Document Root (Root Directory)**.

---

## 1. Nginx

For Nginx, you must point the root directive to the `public` directory and include the custom configuration file located at `resources/nginx/nginx.conf` into your domain's server block configuration.

> [!IMPORTANT]
> **Nginx Configuration Setup:**
> - If `resources/nginx/nginx.conf` is not available, rename `resources/nginx/nginx.conf.example` to `nginx.conf`.
> - Adjust the directory paths defined in `nginx.conf` to match your site's actual server directory.
> - Note that in the future, the website can automatically modify/update this Nginx configuration file dynamically to reduce the need for manual access or configuration adjustments by the user.
> - If you want to customize the generated Nginx settings according to your specific requirements, you can edit the template file directly at `includes/templates/widget/nginx.conf.twig`.

### Example Nginx Server Block Configuration:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    
    # REQUIRED: Point to the public folder
    root /path/to/yoursite.com/public;
    index index.php index.html index.htm;

    # REQUIRED: Include the project's Nginx configuration file
    include /path/to/yoursite.com/resources/nginx/nginx.conf;

    # PHP-FPM handling
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock; # Adjust to your PHP version
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny access to hidden files like .htaccess or .git
    location ~ /\. {
        deny all;
    }
}
```

### Steps:
1. Open the Nginx server block configuration file for your domain (typically located at `/etc/nginx/sites-available/yourdomain.com`).
2. Set the `root` directive to point to the `/path/to/yoursite.com/public` directory.
3. Add the line `include /path/to/yoursite.com/resources/nginx/nginx.conf;` inside the `server { ... }` block. Ensure the path is absolute and correct.
4. Test the Nginx configuration by running:
   ```bash
   sudo nginx -t
   ```
5. Reload Nginx to apply the changes:
   ```bash
   sudo systemctl reload nginx
   ```

---

## 2. Apache

Apache automatically uses the `.htaccess` file provided in the `public` directory to handle URL rewriting and basic security rules. You only need to create a VirtualHost and point the Document Root to the `public` directory.

### Example Apache VirtualHost Configuration:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    
    # REQUIRED: Point to the public folder
    DocumentRoot "/path/to/yoursite.com/public"

    <Directory "/path/to/yoursite.com/public">
        Options -Indexes +FollowSymLinks +MultiViews
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/gdplayer_error.log
    CustomLog ${APACHE_LOG_DIR}/gdplayer_access.log combined
</VirtualHost>
```

### Steps:
1. Ensure the `mod_rewrite` and `mod_headers` modules are enabled on your Apache server:
   ```bash
   sudo a2enmod rewrite headers
   ```
2. Create or edit the Apache VirtualHost file for your website (e.g., at `/etc/apache2/sites-available/yourdomain.com.conf`).
3. Set the `DocumentRoot` and the `<Directory>` path to point to `/path/to/yoursite.com/public`.
4. Ensure `AllowOverride All` is configured inside the `<Directory>` block so that the `.htaccess` file inside the `public` directory is read and applied.
5. Restart Apache:
   ```bash
   sudo systemctl restart apache2
   ```

---

## 3. LiteSpeed Web Server (LSWS) / OpenLiteSpeed

LiteSpeed natively supports Apache `.htaccess` rules. The main configuration can be done via the WebAdmin Console or the virtual host configuration file.

### Steps:
1. Log in to the **LiteSpeed WebAdmin Console** (typically on port 7080).
2. Navigate to **Virtual Hosts** > **Select your Virtual Host** > **General** tab.
3. In the **Base** section, configure:
   - **Document Root**: `/path/to/yoursite.com/public` (REQUIRED to point to the `public` folder).
4. Navigate to the **Rewrite** tab for your Virtual Host:
   - Set **Enable Rewrite**: `Yes`
   - Set **Auto Load from .htaccess**: `Yes`
5. Perform a **Graceful Restart** of LiteSpeed to apply the new configuration.

---

## 4. Database Migration / Update

To perform database migrations or updates, follow these steps:

1. Open your browser and navigate to: `http://yourdomain.com/web-migrate.php`
2. Click the **'Start Database Migration'** button.
3. Wait for the migration process to run and the completion alert to appear.
4. Click the **'Done'** button to finish the process.


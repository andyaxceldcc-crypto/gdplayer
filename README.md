# 🎬 AndyAxcel — Proxy de Video en PHP y API de Re-streaming

[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg?style=flat&logo=php)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-Autoload-orange.svg)](https://getcomposer.org/)
[![Hecho con cURL](https://img.shields.io/badge/Hecho%20con-cURL-blue.svg?logo=curl)](https://curl.se/)
![Strict Types](https://img.shields.io/badge/strict__types-1-8892BF?logo=php)
[![PHPStan Level](https://img.shields.io/badge/PHPStan-level%206-red)](https://phpstan.org/)
[![Licencia](https://img.shields.io/badge/Licencia-Apache_2.0-blue.svg)](https://opensource.org/licenses/Apache-2.0)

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

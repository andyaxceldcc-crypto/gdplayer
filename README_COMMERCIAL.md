# 🎬 GDPlayer Premium — Proxy empresarial de reproductor de video y API de retransmisión

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg?style=flat&logo=php)
![ionCube](https://img.shields.io/badge/Protection-ionCube_Loader-darkgreen.svg)
![Strict Types](https://img.shields.io/badge/strict__types-1-8892BF?logo=php)
![License](https://img.shields.io/badge/License-Commercial_Proprietary-red.svg)

🚀 Te damos la bienvenida a la edición Premium de **GDPlayer**: un proxy en PHP autohospedado, de alto rendimiento y seguro para la reproducción avanzada de video y el enrutamiento de tráfico desde fuentes empresariales remotas.

---

## 📖 Descripción general del producto

**GDPlayer Premium** es un motor comercial de retransmisión (*re-streaming*) de video basado en **PHP y cURL**, diseñado para funcionar como un proxy de video avanzado en entornos de alto tráfico. Evita las restricciones de *hot-linking*, protege tus *tokens* de transmisión en el *backend* y reduce las limitaciones de ancho de banda externas al enrutar el tráfico a través de tu arquitectura de servidor segura.

Esta edición empresarial está fuertemente optimizada para ofrecer velocidad, incluye mecanismos de protección contra ingeniería inversa e integra un sistema estricto de validación de claves de licencia cliente-servidor.

## 💎 Funciones Premium (exclusivas de la edición empresarial)

- 🔁 **Proxy de video avanzado y enrutamiento con caché** desde:
  - Google Drive (`drive.google.com`) y Google Photos (`photos.google.com`)
  - TikTok (`tiktok.com`) y redes de almacenamiento en la nube prémium
- 🔒 **Propiedad intelectual protegida:** la lógica principal está totalmente cifrada y protegida mediante **ionCube Loader** para resguardar tu lógica de negocio y los términos de licencia.
- 🔑 **Sistema de licencias automatizado:** cuenta con una API de activación cliente-servidor fluida. Una clave de licencia válida bloquea de forma segura las instancias de despliegue según tu plan.
- 🌍 **Proxy cURL empresarial:** soporte mejorado para encabezados de solicitud personalizados, transmisión por rangos de bytes (*byte-range* / contenido parcial) y rotación de *user-agent* para proteger la integridad de la conexión.

---

## ⚙️ Instalación y activación de licencia

Antes de desplegar el software, asegúrate de que la infraestructura de tu servidor cumpla estrictamente con todas las especificaciones indicadas en `REQUIREMENTS.md` (incluido el uso obligatorio de **ionCube Loader** y las funciones de ejecución de procesos del sistema).

### 1. Verificación de requisitos

Asegúrate de que las siguientes extensiones de PHP estén activas en tu servidor:

```bash
# Verifica que ionCube y cURL estén habilitados
php -m | grep -E "ionCube|curl|pdo_mysql"
```

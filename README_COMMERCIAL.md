# 🎬 GDPlayer Premium — Enterprise Video Player Proxy & Re-streaming API

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg?style=flat&logo=php)
![ionCube](https://img.shields.io/badge/Protection-ionCube_Loader-darkgreen.svg)
![Strict Types](https://img.shields.io/badge/strict__types-1-8892BF?logo=php)
![License](https://img.shields.io/badge/License-Commercial_Proprietary-red.svg)

🚀 Welcome to the Premium Edition of **GDPlayer**—a self-hosted, high-performance, and secure PHP proxy for advanced video playback and traffic routing from remote enterprise sources.

---

## 📖 Product Overview

**GDPlayer Premium** is a commercial **PHP cURL-based video re-streaming engine** designed to function as an advanced video proxy for high-traffic environments. It bypasses hot-linking restrictions, protects your back-end streaming tokens, and avoids external bandwidth limitations by routing traffic through your secure server architecture.

This enterprise edition is heavily optimized for speed, includes protection mechanisms against reverse engineering, and integrates a strict client-server license key validation system.

## 💎 Premium Features (Enterprise Exclusive)

- 🔁 **Advanced Video Proxy & Caching Routing** from:
    - Google Drive (`drive.google.com`) & Google Photos (`photos.google.com`)
    - TikTok (`tiktok.com`) & Premium Cloud Storage networks
- 🔒 **Secure Intellectual Property:** Core logic is fully encrypted and protected using **ionCube Loader** to secure your business logic and license terms.
- 🔑 **Automated License System:** Features a seamless client-server activation API. One valid license key locks down deployment instances safely according to your tier plan.
- 🌍 **Enterprise cURL Proxy:** Enhanced support for custom request headers, byte-range (partial content) streaming, and user-agent rotation to safeguard connection integrity.

---

## ⚙️ Installation & License Activation

Before deploying the Software, ensure your server infrastructure strictly complies with all specifications stated in `REQUIREMENTS.md` (including mandatory **ionCube Loader** and system process execution functions).

### 1. Verification of Requirements

Make sure the following PHP extensions are running on your server:

```bash
# Verify ionCube and cURL are enabled
php -m | grep -E "ionCube|curl|pdo_mysql"
```

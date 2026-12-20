# 🎬 GDPlayer — PHP Video Player Proxy & Re-streaming API

[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg?style=flat&logo=php)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-Autoload-orange.svg)](https://getcomposer.org/)
[![Made with cURL](https://img.shields.io/badge/Made%20with-cURL-blue.svg?logo=curl)](https://curl.se/)
![Strict Types](https://img.shields.io/badge/strict__types-1-8892BF?logo=php)
[![PHPStan Level](https://img.shields.io/badge/PHPStan-level%206-red)](https://phpstan.org/)
[![License](https://img.shields.io/badge/License-Apache_2.0-blue.svg)](https://opensource.org/licenses/Apache-2.0)
![Build Status](https://img.shields.io/badge/build-passing-brightgreen.svg)

🚀 A self-hosted, modular, and secure PHP proxy for video playback from remote sources like Google Drive, Google Photos, TikTok, and more.

## 📖 Overview

**GDPlayer** is a **PHP cURL-based video re-streaming system** that functions as a **video proxy** for various video hosting platforms (Google Drive, Google Photos, TikTok, etc.).
Its main purpose is to allow videos to be played directly on your website **without direct hot-linking**, protecting privacy and avoiding bandwidth limits from the original source.

The project is designed without framework but supports a **plugin and theme system**, allowing you to extend functionality without modifying the core.

## 🧩 Key Features

- 🔁 **Video Proxy & Re-streaming** from:
    - Google Drive (`drive.google.com`)
    - Google Photos (`photos.google.com`)
    - TikTok (`tiktok.com`)
    - MediaFire, Dropbox, and other sources that support direct streaming

- 🔌 **Plugin & Theme System**
    - Add new features without touching the core codebase
    - PSR-4–based namespace support (`GDPlayer\`, `GDPlayer\Plugin\`, `GDPlayer\Theme\`)

- 🔒 **Secure & PDO Ready**
    - Safe query builder with PDO bindings
    - SQL injection prevention with automatic backtick support on identifiers

- 🌍 **Dynamic cURL Proxy**
    - Supports custom headers, range requests, and content-type passthrough
    - Can be used as a backend for players like **JW Player** or **Plyr**

## ⚡ How the Proxy Works

1. A user opens the player → accessing an endpoint like `/embed/` or `/download/`
2. PHP uses cURL to **fetch video data** from the external source
3. The script returns **stream headers (Content-Type, Range, etc.)** according to the client’s request
4. The player receives and displays the video as if hosted locally

## 🔒 Security

- No video caching by default
- Option to restrict proxy access to specific domains
- Removes referrer headers so the source site cannot detect your domain
- HTTPS-safe and supports partial (byte-range) streaming

## 🧠 Roadmap

- [ ] Add YouTube & Vimeo extractor support
- [ ] Support for adaptive bitrate (HLS/DASH)
- [ ] Authentication middleware for proxy endpoints
- [ ] Redis caching integration for stream tokens

## 👥 Contribution

Fork the repository, create a new branch, and submit a Pull Request.
Make sure your code adheres to **PSR-12** and **PSR-4** standards.

## 📝 License

This project is open-source software licensed under the **Apache License 2.0**.

Please note that the name **GDPlayer** and its logos are protected trademarks. If you modify, fork, or redistribute this software, you are strictly required to follow our [Branding & Trademark Guidelines](BRANDING_GUIDELINES.md) and use a completely different product name.

Copyright © 2020 - 2026 [GDPlayer Developer](https://github.com/gdplayerto). All rights reserved.

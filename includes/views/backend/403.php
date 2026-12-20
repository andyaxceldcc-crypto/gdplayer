<?php
/*
 * Obfuscated by YAK Pro - Php Obfuscator 2.0.17
 * Fecha original: 2026-08-02 11:48:18
 * GitHub: https://github.com/pk-fr/yakpro-po
 */

/*
 * Proyecto: GDPlayer
 * Versión: 4.8.2
 * Autor: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
 */

declare(strict_types=1);

use GDPlayer\Config\App;
use GDPlayer\Presentation\HTML;

// Cerrar la sesión antes de enviar la respuesta.
session_write_close();

// Indicar que el acceso a este recurso está prohibido.
http_response_code(403);

// Mostrar la plantilla de error 403 con sus textos originales.
echo HTML::renderTemplate(
    App::TEMPLATES_PATH . 'backend/default-page.twig',
    [
        'title' => '403 - Acceso prohibido',
        'description' => 'No tienes permiso para acceder a esta página.',
    ],
    false
);

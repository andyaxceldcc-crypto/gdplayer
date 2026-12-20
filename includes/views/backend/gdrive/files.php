<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:18              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Model\GDriveAuth; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto FioCEucW; GBNoAjz2: $list = (new GDriveAuth())->setCriteria("\163\164\141\164\x75\x73", 1)->setOrderBy("\x65\155\x61\151\154", "\x41\x53\103")->get(["\145\155\x61\151\x6c"]); goto LE9YyZQd; FioCEucW: session_write_close(); goto QZxMi4xJ; QZxMi4xJ: Views::adminValidation(); goto GBNoAjz2; LE9YyZQd: echo HTML::renderTemplate(App::TEMPLATES_PATH . "\142\x61\x63\x6b\145\x6e\x64\57\x67\144\x72\151\166\x65\57\146\x69\154\145\x73\56\x74\x77\151\x67", ["\164\x69\x74\x6c\145" => "\x47\157\x6f\x67\x6c\145\40\x44\x72\x69\x76\x65\40\x46\151\154\x65\163", "\x66\157\154\x64\145\x72\x5f\151\x64" => sanitizeHtml($_GET["\x66\x6f\154\x64\x65\x72\x5f\x69\144"] ?? "\x72\x6f\x6f\164"), "\x65\155\x61\x69\x6c" => sanitizeEmail($_GET["\x65\155\x61\151\154"] ?? ''), "\145\155\x61\x69\x6c\137\154\151\163\x74" => array_column($list, "\145\155\x61\151\x6c")], false);

<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:20              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto oksb8iCD; n3sNE9W7: $config->saveAll($_POST, $title); goto MK2oO5aX; oksb8iCD: session_write_close(); goto FN1rsJDa; MK2oO5aX: dkynjzKc: goto RaXzQEPK; bxjt3LLI: $title = "\x53\x4d\x54\x50\x20\163\145\164\164\151\156\x67\163"; goto OIvUEDj7; FN1rsJDa: Views::adminValidation(); goto LTQlrHEY; RaXzQEPK: $settingsDir = App::TEMPLATES_PATH . "\142\141\143\x6b\x65\x6e\x64\x2f\x73\x65\x74\x74\151\156\x67\163\57"; goto VwH8HcN_; LTQlrHEY: $config = new Config(); goto bxjt3LLI; OIvUEDj7: if (!($_SERVER["\x52\x45\121\125\105\123\x54\x5f\x4d\x45\x54\110\117\x44"] === "\120\117\x53\x54")) { goto dkynjzKc; } goto n3sNE9W7; VwH8HcN_: echo HTML::renderTemplate($settingsDir . "\x77\x72\x61\x70\160\x65\x72\x2e\x74\x77\151\x67", ["\143\x6c\145\x61\x72\103\x61\143\x68\x65" => (int) ($_GET["\x63\154\145\x61\162\x43\x61\143\150\145"] ?? 0), "\x74\x69\x74\154\x65" => $title, "\146\157\162\155" => HTML::loadTemplate($settingsDir . "\x66\157\x72\x6d\x73\x2f\x73\x6d\164\160\x2e\x74\167\151\x67"), "\146\x6f\162\155\x5f\x64\x61\164\141" => [...$config->getAll(), ...["\x65\x6d\141\x69\x6c\x5f\160\x72\157\x76\x69\x64\x65\x72" => ["\x67\155\x61\151\x6c" => "\107\155\141\151\x6c", "\x79\x6d\x61\151\154" => "\x59\141\x68\x6f\x6f\41", "\157\x75\x74\154\x6f\x6f\153" => "\117\165\x74\154\x6f\x6f\153", "\157\164\x68\145\162" => "\x4f\164\x68\x65\162"]]]], false);

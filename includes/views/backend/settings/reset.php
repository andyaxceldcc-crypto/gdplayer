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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto uyfhUhZV; ELAhn1s4: (new Config())->reset($title); goto ImX3iyok; vKWwFLXU: $settingsDir = App::TEMPLATES_PATH . "\x62\141\143\x6b\145\156\x64\x2f\163\145\x74\x74\x69\156\147\x73\x2f"; goto mkM1MlwT; uyfhUhZV: session_write_close(); goto FAtkoYRD; cZmnGv8E: if (!($_SERVER["\122\105\121\125\x45\123\x54\137\x4d\x45\x54\x48\117\104"] === "\120\117\123\x54")) { goto hZuWcJjT; } goto ELAhn1s4; FAtkoYRD: Views::adminValidation(); goto ZUIoxzjf; ImX3iyok: hZuWcJjT: goto vKWwFLXU; ZUIoxzjf: $title = "\122\145\x73\x65\164\x20\123\x65\x74\x74\x69\x6e\147\163"; goto cZmnGv8E; mkM1MlwT: echo HTML::renderTemplate($settingsDir . "\x77\x72\x61\160\x70\145\162\x2e\x74\x77\x69\147", ["\x63\154\x65\141\x72\x43\x61\x63\x68\x65" => (int) ($_GET["\x63\x6c\x65\141\x72\x43\x61\x63\x68\145"] ?? 0), "\164\x69\x74\154\145" => $title, "\162\145\163\145\164\x5f\146\157\162\x6d" => HTML::loadTemplate($settingsDir . "\x66\x6f\162\155\163\57\x72\x65\x73\x65\x74\x2e\x74\167\151\147")], false);

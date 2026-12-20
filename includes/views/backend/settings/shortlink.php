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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\BinFile; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto gMuAxQ8s; gMuAxQ8s: session_write_close(); goto xJ0JfTEo; IuUJVY9L: $settingsDir = App::TEMPLATES_PATH . "\x62\141\143\153\145\x6e\144\57\163\145\164\x74\x69\156\x67\x73\57"; goto cPqyNI7L; e4VbX2Hs: $settings = $config->getAll(); goto x7zwnM7A; Kls2Y5rf: yUvbgFe_: goto e4VbX2Hs; xJ0JfTEo: Views::adminValidation(); goto I_CFE_bJ; I_CFE_bJ: $config = new Config(); goto xniwv0fr; h3f1EkGD: $config->saveAll($_POST, $title); goto Kls2Y5rf; x7zwnM7A: $settings["\x73\x68\x6f\x72\164\145\x6e\145\x72\x5f\167\145\x62\x73\151\x74\x65"] = (new BinFile())->getShortenerList(); goto IuUJVY9L; pvctZB1a: if (!($_SERVER["\x52\x45\121\125\x45\123\124\x5f\115\105\124\110\117\x44"] === "\x50\117\x53\x54")) { goto yUvbgFe_; } goto h3f1EkGD; xniwv0fr: $title = "\x53\150\x6f\x72\164\154\x69\156\x6b\40\123\x65\x74\x74\x69\x6e\147\x73"; goto pvctZB1a; cPqyNI7L: echo HTML::renderTemplate($settingsDir . "\x77\x72\x61\x70\x70\145\162\56\x74\167\x69\147", ["\x63\x6c\x65\141\x72\103\141\143\150\145" => (int) ($_GET["\143\154\145\x61\162\x43\141\x63\x68\145"] ?? 0), "\x74\x69\164\x6c\145" => $title, "\x66\x6f\x72\x6d" => HTML::loadTemplate($settingsDir . "\146\157\162\x6d\163\57\x73\x68\x6f\x72\164\154\x69\156\153\56\164\167\151\147"), "\146\x6f\162\155\x5f\x64\141\164\x61" => $settings], false);

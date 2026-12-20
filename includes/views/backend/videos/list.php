<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:21              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\BinFile; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto KIYobJlU; KIYobJlU: session_write_close(); goto TW8SIJRa; eqQILxmw: $supportedSites = (new BinFile())->getHostList(); goto mBaZg3Dh; mBaZg3Dh: ksort($supportedSites, \SORT_NATURAL); goto m1aXeuSJ; TW8SIJRa: Views::userValidation(); goto TxUeNIgE; TxUeNIgE: $filesize = (int) (new Config())->get("\151\155\x70\157\x72\164\137\x66\x69\154\x65\x73\x69\172\x65"); goto eqQILxmw; m1aXeuSJ: echo HTML::renderTemplate(App::TEMPLATES_PATH . "\142\141\143\153\x65\156\x64\57\x76\x69\x64\x65\x6f\163\x2f\154\151\x73\x74\x2e\164\167\151\147", ["\164\x69\164\154\145" => "\126\151\144\x65\x6f\40\x4c\x69\x73\x74", "\163\165\x70\160\157\x72\x74\x65\x64\137\163\x69\x74\145\x73" => $supportedSites, "\x69\155\x70\157\162\164\137\146\x69\154\145\163\x69\172\145" => !empty($filesize) ? $filesize : 1024], false);

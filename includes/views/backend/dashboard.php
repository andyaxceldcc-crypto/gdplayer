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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; use GDPlayer\Service\InstanceCache; goto UT4VXrcR; HPbfs2tH: Views::userValidation(); goto w2b8TeOE; UT4VXrcR: session_write_close(); goto HPbfs2tH; w2b8TeOE: $cache = InstanceCache::getItem("\x68\x69\x64\x65\x2d\145\170\164\x2d\144\151\x61\154\x6f\147"); goto FD1RgYYn; FD1RgYYn: echo HTML::renderTemplate(App::TEMPLATES_PATH . "\x62\141\x63\153\x65\x6e\x64\57\144\141\163\x68\x62\157\141\x72\144\x2e\x74\167\x69\x67", ["\164\x69\x74\154\x65" => "\104\x61\163\150\x62\157\x61\162\x64", "\x68\151\144\145\137\x65\x78\x74\x5f\144\x69\141\x6c\x6f\147" => $cache && $cache->isHit() ? validateBoolean($cache->get()) : false, "\163\145\x72\166\145\162\x5f\x73\x74\x61\164\x75\x73" => HTML::loadTemplate(App::TEMPLATES_PATH . "\x77\151\144\x67\x65\164\57\x73\145\162\166\145\162\55\x73\x74\x61\x74\165\163\56\x74\x77\151\x67")], false);

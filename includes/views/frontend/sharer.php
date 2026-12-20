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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto Ws3BX_SC; NRsxu2bE: if (!(!validateBoolean($config->get("\145\x6e\141\142\x6c\145\137\147\163\x68\x61\162\x65\x72")) && !isAdmin())) { goto Znaw0mxz; } goto KqlM1Mn7; KqlM1Mn7: Views::loadPage403(); goto c5j7Gc24; Ws3BX_SC: session_write_close(); goto OygUMtDl; YNoc3H4Y: Znaw0mxz: goto nievm2az; c5j7Gc24: exit; goto YNoc3H4Y; OygUMtDl: $config = new Config(); goto NRsxu2bE; nievm2az: echo HTML::renderTemplate(App::TEMPLATES_PATH . "\x66\162\x6f\x6e\x74\x65\x6e\144\57\147\x64\x72\151\166\x65\x2d\163\150\141\162\x65\x72\56\x74\x77\151\147", ["\x74\151\x74\x6c\145" => "\107\157\x6f\x67\x6c\x65\40\104\162\x69\x76\145\40\x44\151\x72\145\143\164\x20\x4c\151\156\153\x20\x47\145\156\x65\x72\x61\x74\157\162\x20\46\40\x44\157\167\156\154\157\x61\144\x65\x72", "\144\x65\x73\143\162\x69\x70\164\151\157\156" => "\107\x65\156\x65\162\x61\164\x65\x20\144\151\162\x65\x63\x74\x20\x6c\x69\156\153\163\40\141\156\144\x20\x64\x6f\167\156\154\157\x61\x64\40\107\157\x6f\x67\154\x65\x20\104\162\x69\166\x65\x20\146\x69\154\x65\163\40\x77\x69\x74\150\x6f\x75\x74\40\163\x69\x67\156\151\156\x67\40\x69\x6e\x20\x74\x6f\x20\x61\40\107\x6f\x6f\147\x6c\x65\40\141\x63\143\157\x75\x6e\164\x2e"]);

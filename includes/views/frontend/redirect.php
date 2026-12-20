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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Core\Security; goto XL0i4Btb; e3A6sU86: $redirectUrl = $origin . implode(App::SLASH, $ex); goto oxC3z9Jx; jBnZY3b_: $ex = explode("\x2f\162\x65\144\151\x72\x65\143\x74\x2f", $_SERVER["\122\x45\121\125\x45\123\x54\x5f\x55\x52\x49"]); goto fRUYwDRG; qZa2cN7d: $security = new Security(); goto jBnZY3b_; hksd8u23: $origin = $security->decryptURL($ex[1]); goto jdKpusaL; XL0i4Btb: session_write_close(); goto qZa2cN7d; jdKpusaL: array_splice($ex, 0, 2); goto e3A6sU86; fRUYwDRG: $ex = explode(App::SLASH, end($ex)); goto hksd8u23; C0mq6aDH: redirectTo($redirectUrl); goto OeJ_C6m7; oxC3z9Jx: if (!validateUrl($redirectUrl)) { goto Lls2XFY6; } goto C0mq6aDH; OeJ_C6m7: Lls2XFY6:

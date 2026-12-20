<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:15              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Helper; class StreamHelper { private function __construct() { \session_write_close(); } public static function createResponseError(int $httpCode = 0, string $message = "\x4e\x6f\x74\40\x66\x6f\165\x6e\144"): string { \createResponseHeaders([], false, 0, $httpCode); return match (true) { !empty($message) => $message, $httpCode >= 500 => "\x53\x65\162\166\145\162\x20\145\162\162\x6f\x72", $httpCode === 400 => "\102\x61\x64\x20\162\145\161\x75\145\163\164", $httpCode === 401 => "\x55\156\x61\x75\x74\150\x6f\162\x69\172\x65\144", $httpCode === 403 => "\101\143\143\145\x73\x73\40\x64\x65\x6e\x69\x65\144", default => $message, }; } }

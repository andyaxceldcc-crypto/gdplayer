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
 declare (strict_types=1); goto PK9FFD4w; Y3t2qSO7: $response = (new GDPlayer\Core\API())->response($_GET["\160"] ?? ''); goto wXNp1uzX; yV5USRWy: createResponseHeaders(); goto Y3t2qSO7; PK9FFD4w: session_write_close(); goto UdkEmgEe; UdkEmgEe: set_time_limit(0); goto UrCa52WP; wXNp1uzX: $contentType = substr($response, 0, 1) === "\173" ? "\141\160\x70\x6c\x69\x63\x61\164\151\x6f\156\57\x6a\163\x6f\156" : "\x74\145\x78\x74\57\160\x6c\141\151\x6e"; goto rZVCkqKu; UrCa52WP: ignore_user_abort(false); goto yV5USRWy; rZVCkqKu: createResponseHeaders(["\x43\x6f\156\x74\x65\156\164\x2d\x54\x79\160\145\72\40" . $contentType]); goto lIbIelkZ; lIbIelkZ: echo $response;

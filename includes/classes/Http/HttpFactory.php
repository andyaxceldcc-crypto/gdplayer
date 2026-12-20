<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:17              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Http; use Nyholm\Psr7\Factory\Psr17Factory; use Nyholm\Psr7Server\ServerRequestCreator; use Psr\Http\Message\ResponseInterface; use Psr\Http\Message\ServerRequestInterface; class HttpFactory { private static ?Psr17Factory $psr17Factory = null; public static function createRequestFromGlobals(): ServerRequestInterface { goto BxPHLPET; nPpE6MEq: return $creator->fromGlobals(); goto tH20ynQD; MI19GGVz: $creator = new ServerRequestCreator($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory); goto nPpE6MEq; BxPHLPET: $psr17Factory = self::getPsr17Factory(); goto MI19GGVz; tH20ynQD: } public static function createResponse(int $code = 200, string $reasonPhrase = ''): ResponseInterface { return self::getPsr17Factory()->createResponse($code, $reasonPhrase); } public static function getPsr17Factory(): Psr17Factory { goto BgMXZbDl; Ged6WDKx: BETv6arj: goto qdDzTK1X; aKtvfsFR: self::$psr17Factory = new Psr17Factory(); goto Ged6WDKx; BgMXZbDl: if (!(self::$psr17Factory === null)) { goto BETv6arj; } goto aKtvfsFR; qdDzTK1X: return self::$psr17Factory; goto PvscbDPo; PvscbDPo: } }

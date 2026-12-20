<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:16              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Hosting; use GDPlayer\Config\App; final class Tiktok extends \GDPlayer\Core\Extractor { public function __construct(string $id = '') { goto HTpWqOJz; m6AB3s8J: dreD0GRz: goto mf2gWcqc; f082jJjy: $this->sources[0]["\146\x69\x6c\x65"] = \strtr(\rawurldecode($this->sources[0]["\x66\x69\154\x65"]), ["\x5c\165\x30\60\x32\106" => App::SLASH]); goto J9pqTXXo; EcXjyuKS: if (empty($this->sources[0]["\x66\151\154\x65"])) { goto yZoCnPxb; } goto f082jJjy; rAbBT8IG: $this->image = \strtr(\rawurldecode($this->image), ["\x5c\165\x30\60\x32\106" => App::SLASH]); goto m6AB3s8J; Xulrmuic: if (empty($this->image)) { goto dreD0GRz; } goto rAbBT8IG; HTpWqOJz: parent::__construct($id); goto EcXjyuKS; J9pqTXXo: yZoCnPxb: goto Xulrmuic; mf2gWcqc: } }

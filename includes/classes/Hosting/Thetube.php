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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Thetube extends \GDPlayer\Core\XVFSParser { protected string $baseURL = "\x68\x74\x74\x70\x73\x3a\57\57\x77\x77\167\x2e\164\x68\x65\x2e\x74\165\142\x65\57"; public function __construct(string $id = '') { parent::__construct($id); $this->getDOMTitle($this->baseURL . $id, "\x68\x31\x2e\x68\65"); } }

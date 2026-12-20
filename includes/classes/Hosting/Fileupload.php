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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Fileupload extends \GDPlayer\Core\XVFSParser { protected string $baseURL = "\x68\164\x74\x70\x73\x3a\x2f\x2f\x77\167\167\x2e\146\x69\x6c\x65\x2d\165\x70\x6c\157\x61\x64\x2e\x6f\162\147\x2f"; public function __construct(string $id = '') { goto Np1Sv7vR; Nzejgq53: $this->getDOMTitle($this->baseURL . $id, "\150\61"); goto n7_dQa6E; Np1Sv7vR: $this->url = $this->baseURL . "\x65\155\x62\145\x64\x2d" . $id . "\56\x68\164\155\154"; goto PfZsQFMj; PfZsQFMj: parent::__construct($id); goto Nzejgq53; n7_dQa6E: } }

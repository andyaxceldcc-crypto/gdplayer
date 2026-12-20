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
 declare (strict_types=1); namespace GDPlayer\Hosting; class Earnvids extends \GDPlayer\Core\XVFSParser { protected string $baseURL = "\x68\164\x74\160\x73\x3a\x2f\57\x6d\157\x72\x65\x6e\143\x69\165\x73\x2e\143\157\155\x2f"; public function __construct(string $id = '') { goto ZLUK0P2a; ZLUK0P2a: $this->url = $this->baseURL . "\145\x6d\142\x65\144\x2f" . $id; goto hClpcYDG; Wq57DW76: $this->getDOMTitle($this->baseURL . "\146\x69\154\145\57" . $this->id); goto GEApIHLr; hClpcYDG: parent::__construct($id); goto Wq57DW76; GEApIHLr: } }

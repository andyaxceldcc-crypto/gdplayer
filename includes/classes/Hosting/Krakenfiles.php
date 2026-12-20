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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Krakenfiles extends \GDPlayer\Core\XVFSParser { public function __construct(string $id = '') { goto nJYnrDdW; nJYnrDdW: parent::__construct($id); goto DI6GLUsG; mfYYW4vf: Hjdl0G07: goto Cn4PB3X0; DI6GLUsG: if (empty($this->sources)) { goto Hjdl0G07; } goto SC54gW82; Cn4PB3X0: $this->getDOMTitle($this->url, "\56\143\x6f\x69\x6e\x2d\x69\x6e\x66\x6f\40\x68\65"); goto yJ60sp0x; SC54gW82: $this->sources = \array_map(function ($dt) { goto vlDknQxD; w8MV3tGL: return $dt; goto leNNRbsk; vlDknQxD: $file = \htmlspecialchars_decode($dt["\x66\151\154\x65"]); goto HWs8q9LA; HWs8q9LA: $dt["\146\x69\x6c\x65"] = \str_starts_with($file, "\150\164\x74\x70") ? $file : "\x68\x74\x74\x70\x73\72\57\x2f"; goto w8MV3tGL; leNNRbsk: }, $this->sources); goto mfYYW4vf; yJ60sp0x: } }

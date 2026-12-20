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
 declare (strict_types=1); namespace GDPlayer\Model; class LoadBalancer extends \GDPlayer\Database\MySQL\Model { public function __construct() { $this->table = "\164\x62\137\154\157\141\144\x62\141\154\x61\x6e\x63\x65\x72\x73"; parent::__construct(); } public function prepareData(array $input): array { goto Du62Nc7g; Zx6k91MH: $data["\x75\x70\x64\141\164\x65\x64"] = \time(); goto uypJ14Kj; DJjthL3X: $data["\154\151\156\153"] = \rtrim(\sanitizeUrl($input["\x6c\151\156\x6b"]), "\57") . "\57"; goto ronxRog9; Q66Hji13: $data["\156\x61\x6d\145"] = \sanitizeHtml($input["\156\141\155\145"]); goto DJjthL3X; ronxRog9: $data["\163\164\141\164\165\163"] = isset($input["\x73\164\141\164\165\163"]) ? 1 : 0; goto ik0HpB3I; tA1h3j7W: $data["\x64\151\x73\141\x6c\x6c\157\167\x5f\143\157\x6e\x74\151\x6e\145\156\x74"] = !empty($input["\x64\x69\x73\141\154\154\157\167\137\x63\157\x6e\164\151\156\x65\x6e\x74"]) ? \array_values(\array_filter($input["\144\x69\x73\x61\154\x6c\157\167\x5f\143\x6f\x6e\164\x69\156\145\156\x74"])) : []; goto Zx6k91MH; uypJ14Kj: return $data; goto rnZ8DlMx; zFTCpS4K: $data["\x64\151\163\141\154\x6c\157\x77\137\x68\x6f\x73\x74\163"] = !empty($input["\x64\x69\x73\141\x6c\x6c\157\x77\x5f\x68\157\163\x74\x73"]) ? \array_values(\array_filter($input["\144\151\163\141\x6c\x6c\157\x77\137\x68\157\x73\164\x73"])) : []; goto tA1h3j7W; Du62Nc7g: $data = []; goto Q66Hji13; ik0HpB3I: $data["\x70\x75\x62\154\151\x63"] = 0; goto zFTCpS4K; rnZ8DlMx: } }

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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class VideoHashMigration extends Migrate { protected string $table = "\164\x62\137\x76\x69\144\x65\157\163\x5f\x68\141\163\150"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\150\x6f\163\164", 50)->addVarchar("\150\157\163\x74\x5f\x69\x64", 2048)->addVarchar("\147\x64\162\x69\x76\x65\x5f\x65\155\x61\x69\154", 254)->addLongText("\x64\141\164\x61")->addIndex(["\150\x6f\163\x74", "\150\157\163\164\x5f\151\x64\50\x32\65\65\51"], "\166\x69\144\x65\x6f\163\137\x68\x61\163\150\137\x69\144\x78")->addIndex("\x67\x64\162\x69\x76\x65\x5f\145\x6d\x61\151\x6c", "\147\144\x72\x69\x76\x65\137\145\x6d\141\x69\x6c\x5f\151\x64\x78"); return $this; } }

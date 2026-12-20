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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class TmpVideoSourceMigration extends Migrate { protected string $table = "\164\155\160\x5f\166\x69\x64\x65\x6f\x73\137\x73\x6f\165\x72\x63\145\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\150\157\x73\164", 50)->addVarchar("\150\157\x73\x74\137\151\x64", 2048)->addTinyInt("\144\154", "\60")->addIndex(["\150\x6f\163\164", "\150\x6f\x73\x74\x5f\151\144\x28\x32\x35\65\51"], "\x74\x6d\160\x5f\x76\x69\144\145\157\x73\x5f\163\x6f\x75\x72\x63\x65\x73\137\151\x64\170"); return $this; } }

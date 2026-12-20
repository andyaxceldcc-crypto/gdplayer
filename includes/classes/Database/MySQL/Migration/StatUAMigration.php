<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:14              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class StatUAMigration extends Migrate { protected string $table = "\164\x62\x5f\163\164\x61\x74\163\137\x75\141"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x75\x61", 255)->addIndex("\x75\141", "\165\x61\137\x69\144\x78", true); return $this; } }

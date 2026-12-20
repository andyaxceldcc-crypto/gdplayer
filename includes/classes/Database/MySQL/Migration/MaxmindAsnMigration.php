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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class MaxmindAsnMigration extends Migrate { protected string $table = "\x74\142\137\155\141\170\x6d\x69\x6e\x64\137\x61\x73\156"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x6e\141\155\x65"); return $this; } }

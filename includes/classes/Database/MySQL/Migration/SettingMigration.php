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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class SettingMigration extends Migrate { protected string $table = "\x74\x62\x5f\x73\145\164\x74\x69\x6e\147\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x6b\145\171", 150)->addMediumText("\x76\141\x6c\x75\x65")->addIndex("\153\x65\x79", "\x6b\x65\171\x5f\151\x64\170", true); return $this; } }

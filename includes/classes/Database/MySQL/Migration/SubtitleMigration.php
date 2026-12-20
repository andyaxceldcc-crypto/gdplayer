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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class SubtitleMigration extends Migrate { protected string $table = "\x74\x62\x5f\x73\x75\x62\164\x69\164\154\145\x73"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addBigInt("\166\151\x64")->addInt("\x75\151\x64")->addVarchar("\x6c\151\156\x6b", 2048)->addVarchar("\154\141\x6e\x67\165\x61\x67\x65", 50)->addTinyInt("\x6f\x72\144\145\162", "\x30", 3)->addInt("\x63\x72\145\141\164\x65\144", "\x30")->addInt("\x75\x70\144\141\x74\145\x64", "\60")->addIndex("\157\x72\x64\145\162", "\157\162\144\145\162\x5f\x69\144\x78")->addForeignKey("\x76\x69\144", "\x74\x62\x5f\166\x69\144\145\157\x73", "\x69\x64")->addForeignKey("\x75\x69\x64", "\x74\142\x5f\x75\163\x65\x72\x73", "\x69\x64"); return $this; } }

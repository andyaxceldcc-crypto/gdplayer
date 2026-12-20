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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class SubtitleManagerMigration extends Migrate { protected string $table = "\164\142\x5f\x73\x75\x62\x74\151\x74\154\x65\137\155\141\x6e\x61\x67\145\x72"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addInt("\x75\151\x64")->addVarchar("\150\157\163\164", 263)->addVarchar("\x66\x69\x6c\x65\137\156\141\x6d\145")->addInt("\x66\151\154\x65\137\x73\x69\x7a\145", "\60")->addVarchar("\x66\151\x6c\x65\x5f\x74\171\160\x65", 25)->addVarchar("\154\x61\x6e\147\x75\141\x67\x65", 50)->addInt("\x63\x72\x65\141\164\x65\x64", "\60")->addInt("\165\160\x64\141\164\x65\144", "\60")->addIndex("\x66\151\x6c\x65\137\x6e\141\155\x65", "\146\151\x6c\145\x5f\x6e\141\x6d\145\x5f\x69\x64\170", true)->addIndex("\150\x6f\x73\x74\50\x32\65\x35\x29", "\x68\x6f\x73\x74\x5f\151\144\x78")->addIndex("\154\141\x6e\x67\x75\x61\147\x65", "\154\x61\156\x67\x75\141\147\145\137\151\x64\x78")->addIndex("\143\162\145\x61\164\145\144", "\143\x72\145\141\164\x65\x64\x5f\x69\144\170")->addIndex("\x75\160\144\141\x74\x65\x64", "\165\160\144\x61\164\145\144\x5f\151\144\170")->addForeignKey("\x75\x69\144", "\164\142\x5f\x75\163\x65\x72\163", "\x69\144"); return $this; } }

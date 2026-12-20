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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class GDriveAuthMigration extends Migrate { protected string $table = "\x74\142\x5f\x67\144\x72\x69\x76\x65\137\141\x75\x74\x68"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x65\x6d\141\x69\154")->addVarchar("\141\x70\151\x5f\x6b\145\171", 50)->addVarchar("\143\x6c\x69\145\156\x74\x5f\151\144", 100)->addVarchar("\x63\154\151\x65\x6e\164\x5f\x73\x65\143\162\x65\164", 50)->addVarchar("\162\x65\146\162\x65\x73\150\x5f\x74\157\x6b\x65\156", 150)->addTinyInt("\163\164\x61\x74\x75\x73", "\60")->addTinyInt("\x62\171\x70\141\x73\x73", "\60")->addInt("\x63\x72\x65\x61\x74\x65\144", "\60")->addInt("\x75\x70\x64\141\x74\x65\144", "\x30")->addIndex("\145\x6d\141\151\x6c", "\147\x64\x61\165\164\x68\137\145\155\x61\151\154\137\x69\144\x78", true)->addIndex("\163\x74\x61\x74\165\x73", "\147\144\141\165\x74\150\x5f\163\x74\141\x74\165\x73\x5f\151\144\170")->addIndex("\142\171\160\x61\x73\163", "\x62\171\x70\141\163\163\137\x69\x64\170"); return $this; } }

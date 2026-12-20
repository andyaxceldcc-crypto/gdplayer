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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class UserMigration extends Migrate { protected string $table = "\164\142\x5f\x75\163\x65\x72\x73"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x75\x73\x65\x72", 50)->addVarchar("\x65\155\141\151\154", 254)->addVarchar("\160\x61\163\163\x77\157\x72\x64", 500)->addVarchar("\156\141\x6d\x65", 50)->addTinyInt("\162\157\x6c\x65", "\61")->addTinyInt("\163\x74\x61\x74\165\163", "\60")->addInt("\143\162\x65\141\x74\x65\144", "\x30")->addInt("\x75\x70\x64\x61\164\145\144", "\x30")->addIndex("\165\163\145\x72", "\x75\163\x65\162\137\151\144\170", true)->addIndex("\x65\155\141\x69\x6c", "\x75\x73\x65\162\x5f\x65\x6d\141\x69\154\137\x69\x64\170", true)->addIndex("\x72\x6f\154\x65", "\162\157\x6c\145\x5f\151\144\x78")->addIndex("\163\x74\141\164\165\x73", "\165\x73\x65\x72\x5f\x73\x74\141\164\x75\163\137\x69\144\x78")->addIndex("\x63\x72\145\x61\x74\145\144", "\x63\162\145\x61\x74\145\x64\137\151\144\x78")->addIndex("\x75\160\x64\141\x74\x65\144", "\165\x70\144\141\x74\145\x64\x5f\x69\144\x78"); return $this; } }

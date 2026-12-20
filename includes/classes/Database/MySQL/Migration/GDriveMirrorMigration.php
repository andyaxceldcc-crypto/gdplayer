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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class GDriveMirrorMigration extends Migrate { protected string $table = "\x74\142\137\147\144\x72\x69\x76\145\x5f\x6d\151\162\162\157\162\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\x67\x64\x72\x69\166\x65\x5f\x69\x64", 50)->addVarchar("\x6d\151\x72\162\x6f\x72\x5f\x69\144", 50)->addVarchar("\x6d\151\162\x72\x6f\x72\x5f\145\x6d\141\151\x6c")->addInt("\143\x72\x65\x61\x74\x65\144", "\x30")->addIndex("\x67\144\162\x69\x76\x65\x5f\x69\144", "\147\155\x69\x72\x5f\147\144\x72\x69\x76\145\x5f\151\x64\137\151\144\170")->addIndex("\x6d\151\162\162\157\162\x5f\x69\144", "\x6d\151\162\x72\x6f\x72\137\x69\x64\x5f\151\144\x78")->addForeignKey("\155\151\162\162\157\x72\137\145\155\x61\x69\x6c", "\164\142\137\147\x64\162\151\x76\145\137\x61\x75\x74\x68", "\145\155\x61\151\x6c", "\x63\141\x73\x63\x61\144\x65", "\x63\x61\163\143\x61\144\145"); return $this; } }

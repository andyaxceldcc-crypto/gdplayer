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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class VideoMigration extends Migrate { protected string $table = "\164\142\x5f\x76\151\x64\x65\157\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\164\151\164\154\145")->addVarchar("\150\x6f\x73\164", 50)->addVarchar("\x68\x6f\163\x74\137\151\144", 2048)->addInt("\x75\151\x64")->addVarchar("\163\154\x75\147", 150, null)->addTinyInt("\x73\x74\141\x74\165\x73", "\61")->addTinyInt("\x64\x6d\x63\141", "\60")->addInt("\166\151\x65\167\163", "\x30")->addVarchar("\x70\x6f\163\164\x65\x72", 2048)->addInt("\x63\x72\x65\141\164\x65\x64", "\60")->addInt("\x75\160\144\141\x74\x65\144", "\60")->addIndex(["\150\x6f\x73\x74", "\150\x6f\x73\x74\x5f\x69\x64\50\x32\x35\65\x29"], "\166\x69\144\145\157\x73\137\151\x64\x78")->addIndex("\163\x6c\x75\147", "\163\x6c\x75\147\x5f\x69\144\x78", true)->addIndex("\x73\x74\141\x74\x75\163", "\166\151\144\x65\x6f\137\163\x74\141\x74\165\x73\137\151\x64\x78")->addIndex("\x64\x6d\143\x61", "\144\155\x63\141\137\x69\144\170")->addIndex("\x76\x69\145\167\x73", "\166\x69\x65\x77\x73\137\x69\144\170")->addIndex("\164\x69\164\x6c\x65", "\x74\151\164\154\145\x5f\151\144\170")->addIndex("\160\157\x73\164\145\x72\50\62\x35\x35\51", "\x70\157\x73\x74\x65\x72\137\x69\x64\x78")->addIndex("\143\162\145\141\x74\x65\x64", "\143\x72\145\x61\x74\145\144\137\151\144\170")->addIndex("\x75\x70\144\x61\164\145\x64", "\x75\160\x64\x61\164\x65\144\x5f\x69\x64\170")->addForeignKey("\165\x69\144", "\x74\142\x5f\x75\163\145\x72\163", "\151\144"); return $this; } }

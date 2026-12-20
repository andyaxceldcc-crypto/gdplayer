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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class StatMigration extends Migrate { protected string $table = "\164\142\x5f\x73\x74\141\x74\x73"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addBigInt("\166\151\144")->addVarchar("\151\160", 45)->addInt("\141\163\x6e", null)->addChar("\x63\157\165\x6e\x74\162\171", 5, null)->addInt("\165\141")->addInt("\143\162\x65\141\x74\145\x64", "\60")->addIndex("\x69\160", "\163\164\141\164\137\151\x70\x5f\x69\144\170")->addIndex("\x61\x73\156", "\x61\163\156\x5f\x69\144\x78")->addIndex("\x63\x6f\165\156\164\162\171", "\x73\x74\x61\164\x5f\143\x6f\x75\156\x74\162\x79\x5f\x69\x64\x78")->addIndex("\x63\162\x65\x61\164\x65\x64", "\x63\x72\x65\141\x74\145\144\137\151\144\x78")->addForeignKey("\x76\x69\x64", "\x74\142\137\166\x69\144\x65\157\x73", "\151\144")->addForeignKey("\x75\141", "\164\x62\x5f\163\164\141\x74\x73\x5f\x75\141", "\x69\x64"); return $this; } }

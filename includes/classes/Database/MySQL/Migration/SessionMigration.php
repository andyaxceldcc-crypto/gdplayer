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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; class SessionMigration extends Migrate { protected string $table = "\x74\x62\x5f\163\145\x73\163\151\157\156\163"; public function build(): self { $this->id()->addVarchar("\x75\x73\x65\x72\x6e\x61\x6d\x65", 50)->addVarchar("\151\x70", 45)->addVarchar("\x74\157\x6b\145\156")->addVarchar("\x75\163\x65\x72\x61\147\x65\x6e\x74")->addInt("\x65\170\x70\151\162\145\x73", "\60")->addInt("\x73\164\x61\x74", "\71")->addInt("\x63\162\x65\141\x74\x65\144", "\60")->addIndex("\x69\160", "\163\145\163\x73\151\x6f\156\x5f\151\160\137\x69\144\170")->addIndex(["\x74\x6f\153\145\x6e", "\x65\x78\x70\151\162\x65\x73", "\163\x74\141\164", "\x75\x73\x65\162\x61\147\x65\156\x74"], "\163\x65\163\163\x69\x6f\x6e\x5f\x69\144\170")->addIndex("\143\x72\145\141\164\x65\144", "\143\x72\145\141\164\x65\144\x5f\151\x64\x78")->addForeignKey("\165\163\x65\162\156\141\155\x65", "\164\x62\x5f\x75\163\145\162\163", "\165\x73\x65\x72", "\143\141\x73\x63\x61\x64\145", "\143\x61\x73\143\x61\x64\145"); return $this; } }

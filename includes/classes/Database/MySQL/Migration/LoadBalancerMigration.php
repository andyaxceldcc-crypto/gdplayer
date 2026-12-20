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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class LoadBalancerMigration extends Migrate { protected string $table = "\164\142\x5f\154\x6f\x61\x64\142\141\x6c\141\156\x63\x65\x72\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id(true)->addVarchar("\x6e\141\155\145", 50)->addVarchar("\154\151\x6e\153", 263)->addText("\x64\x69\x73\141\x6c\154\157\167\x5f\x68\x6f\163\x74\163")->addText("\x64\151\x73\x61\154\154\x6f\x77\x5f\x63\x6f\x6e\164\151\x6e\x65\x6e\164")->addTinyInt("\x73\x74\141\164\165\x73", "\60")->addTinyInt("\160\165\x62\154\151\143", "\60")->addInt("\x63\x72\x65\141\x74\x65\x64", "\60")->addInt("\165\160\144\141\x74\x65\144", "\x30")->addIndex("\x6c\151\x6e\153", "\x6c\x69\x6e\x6b\137\151\144\x78", true)->addFulltextIndex("\x64\151\163\141\x6c\x6c\157\167\x5f\150\x6f\163\164\x73", "\x64\151\163\141\154\154\x6f\x77\137\x68\x6f\x73\164\163\x5f\151\x64\x78")->addFulltextIndex("\144\151\x73\141\154\154\x6f\x77\x5f\143\x6f\x6e\164\x69\x6e\x65\x6e\164", "\x64\151\x73\141\154\154\x6f\167\137\143\157\x6e\x74\151\x6e\x65\156\x74\x5f\x69\x64\x78")->addIndex("\x73\x74\x61\x74\165\x73", "\154\x62\x5f\x73\164\141\164\165\163\137\x69\144\x78")->addIndex("\x70\165\x62\154\x69\143", "\x70\165\x62\x6c\x69\x63\x5f\x69\144\x78")->addIndex("\143\162\145\x61\x74\145\144", "\143\162\145\141\164\145\x64\x5f\x69\144\x78")->addIndex("\165\x70\x64\141\x74\145\x64", "\x75\x70\x64\141\164\145\x64\x5f\151\x64\170"); return $this; } }

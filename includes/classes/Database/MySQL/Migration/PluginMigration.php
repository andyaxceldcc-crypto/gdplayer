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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; class PluginMigration extends Migrate { protected string $table = "\x74\142\x5f\160\154\x75\147\151\x6e\163"; public function build(): self { $this->id(true)->addVarchar("\156\x61\x6d\x65", 50)->addVarchar("\146\x6f\154\144\x65\162", 50)->addText("\143\157\x6e\146\151\x67")->addTinyInt("\x73\x74\x61\164\x75\x73", "\60")->addInt("\143\x72\145\141\x74\x65\x64", "\x30")->addInt("\x75\x70\144\x61\164\x65\x64", "\x30")->addIndex(["\156\141\x6d\145", "\x66\157\x6c\x64\x65\x72"], "\160\154\x75\147\151\x6e\137\x69\144\x78", true)->addIndex("\x73\x74\x61\164\x75\x73", "\160\154\x75\147\151\156\x5f\163\164\141\x74\165\163\137\x69\x64\x78")->addIndex("\143\x72\145\x61\x74\x65\144", "\x63\162\145\x61\x74\x65\x64\137\x69\x64\170")->addIndex("\165\160\x64\x61\x74\x65\x64", "\165\160\x64\x61\x74\145\x64\137\151\x64\x78"); return $this; } }

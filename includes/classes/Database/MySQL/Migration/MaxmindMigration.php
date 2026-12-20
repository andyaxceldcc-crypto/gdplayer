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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; class MaxmindMigration extends Migrate { protected string $table = "\164\x62\137\155\141\170\x6d\x69\x6e\x64"; public function build(): self { $this->id()->addVarchar("\151\x70", 45)->addTinyInt("\160\x72\145\x66\x69\x78\137\154\x65\156", null, 3)->addInt("\141\163\x6e", null)->addChar("\143\157\156\164\151\156\x65\x6e\x74", 2)->addVarchar("\x63\x6f\165\x6e\164\162\x79", 5)->addIndex("\151\x70", "\155\x61\x78\155\151\156\144\137\151\x70\137\151\x64\x78", true)->addIndex("\143\157\156\164\151\156\145\156\164", "\x63\157\156\x74\x69\x6e\145\156\x74\137\151\144\x78")->addIndex("\143\x6f\165\x6e\164\x72\x79", "\155\141\170\155\151\x6e\x64\x5f\143\157\x75\156\164\162\x79\x5f\x69\144\170")->addForeignKey("\141\x73\156", "\164\142\x5f\155\141\x78\x6d\151\156\x64\137\141\163\x6e", "\151\144", "\123\105\x54\40\x4e\x55\114\x4c"); return $this; } }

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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class VideoSourceMigration extends Migrate { protected string $table = "\164\x62\x5f\166\x69\144\x65\157\163\137\163\x6f\165\162\x63\145\x73"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\150\x6f\x73\x74", 50)->addVarchar("\x68\157\163\x74\x5f\x69\x64", 2048)->addMediumText("\144\x61\164\141")->addTinyInt("\144\x6c", "\x30")->addInt("\x65\170\x70\x69\162\x65\144", "\x30")->addInt("\x73\x69\144", null)->addVarchar("\151\x70", 45)->addVarchar("\165\141", 255)->addVarchar("\154\141\156\x67", 50)->addVarchar("\x63\x69\160", 45)->addInt("\143\x72\145\141\x74\145\x64", "\x30")->addIndex(["\x68\157\163\x74", "\150\x6f\163\x74\x5f\x69\x64\50\x32\x35\x35\x29", "\145\170\160\x69\x72\145\144", "\144\154", "\x75\x61", "\x6c\x61\156\147"], "\166\x69\144\x65\x6f\163\137\x73\x6f\x75\162\143\145\x73\137\151\144\170")->addIndex("\151\160", "\166\151\144\x65\x6f\163\137\163\x6f\x75\162\x63\145\163\137\x69\x70\x5f\x69\x64\170")->addIndex("\x63\151\160", "\x63\x69\160\137\x69\x64\170")->addIndex("\145\x78\160\151\162\x65\x64", "\145\170\160\x69\162\145\144\x5f\151\x64\170")->addIndex("\x63\x72\x65\x61\x74\x65\x64", "\x63\162\x65\x61\164\145\144\x5f\x69\144\x78")->addFulltextIndex("\x64\x61\x74\141", "\x64\x61\x74\141\x5f\151\144\170")->addForeignKey("\x73\x69\144", "\164\x62\x5f\154\157\141\x64\x62\141\154\141\x6e\x63\145\162\x73", "\151\x64", "\x53\105\124\40\116\x55\x4c\x4c"); return $this; } }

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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class VideoAlternativeMigration extends Migrate { protected string $table = "\164\142\x5f\166\151\x64\x65\157\x73\x5f\x61\x6c\x74\x65\x72\x6e\x61\x74\151\x76\x65\163"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addBigInt("\166\x69\144")->addVarchar("\x68\x6f\x73\x74", 50)->addVarchar("\150\x6f\x73\164\137\x69\144", 2048)->addTinyInt("\157\x72\x64\x65\162", "\60", 3)->addIndex(["\150\x6f\x73\164", "\150\x6f\163\164\137\x69\x64\x28\62\65\x35\51"], "\x76\151\x64\x65\157\163\137\141\154\164\145\x72\156\x61\164\151\x76\145\x73\137\x69\x64\x78")->addForeignKey("\166\151\144", "\x74\x62\137\x76\151\144\145\x6f\x73", "\x69\144")->addIndex("\157\162\x64\145\162", "\x6f\x72\144\x65\162\137\151\x64\x78"); return $this; } }

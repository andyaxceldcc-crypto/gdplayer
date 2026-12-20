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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class GDriveQueueMigration extends Migrate { protected string $table = "\164\x62\x5f\147\144\162\151\166\145\137\161\x75\145\165\x65"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\147\144\x72\x69\166\145\x5f\x69\x64", 50)->addTinyInt("\144\x65\154\141\x79\145\x64", "\60")->addIndex("\147\x64\x72\151\166\x65\137\151\144", "\147\x71\165\145\x5f\x67\144\162\151\166\x65\x5f\x69\144\137\151\x64\x78", true); return $this; } }

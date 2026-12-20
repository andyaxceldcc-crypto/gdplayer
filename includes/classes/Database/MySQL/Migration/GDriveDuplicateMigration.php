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
 declare (strict_types=1); namespace GDPlayer\Database\MySQL\Migration; use GDPlayer\Database\MySQL\Migrate; final class GDriveDuplicateMigration extends Migrate { protected string $table = "\x74\x62\x5f\x67\x64\162\x69\x76\145\137\144\165\160\154\x69\143\141\x74\x65"; public function __debugInfo(): array { return \GDPlayer\Config\App::info(); } public function build(): self { $this->id()->addVarchar("\147\x64\x72\151\x76\145\137\x69\x64", 50)->addVarchar("\147\x64\x72\x69\x76\145\x5f\x65\155\141\151\x6c")->addVarchar("\x74\x69\164\154\145")->addText("\x64\145\x73\143\x72\151\x70\x74\x69\x6f\156")->addBigInt("\146\x69\154\145\x53\x69\x7a\145", "\x30")->addVarchar("\x6d\x64\x35\x43\x68\x65\x63\153\x73\x75\155", 32)->addVarchar("\163\150\x61\x31\x43\150\x65\x63\x6b\163\165\x6d", 40)->addVarchar("\x73\x68\141\62\x35\66\x43\150\x65\143\x6b\163\x75\x6d", 64)->addIndex("\x67\144\x72\x69\166\x65\x5f\151\x64", "\x67\x64\x75\x70\x5f\147\x64\x72\x69\166\145\137\x69\144\x5f\x69\x64\170", true)->addIndex(["\164\x69\164\x6c\x65", "\x64\145\163\143\x72\x69\x70\164\151\157\156\x28\x32\x35\65\x29"], "\x67\x64\x72\151\166\145\x5f\144\x75\160\x6c\151\x63\x61\x74\x65\x5f\x69\144\170"); return $this; } }

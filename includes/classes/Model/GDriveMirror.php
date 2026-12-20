<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:17              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Model; class GDriveMirror extends \GDPlayer\Database\MySQL\Model { public function __construct() { $this->table = "\164\142\137\x67\x64\162\151\166\x65\x5f\155\151\x72\162\157\162\x73"; parent::__construct(); } public function deleteByMirrorEmail(string $mirrorEmail): bool { goto rcJ4cErr; rcJ4cErr: if (!empty($mirrorEmail)) { goto OeGEM4Y5; } goto msIGh8Z3; msIGh8Z3: return false; goto AMcx5o3i; H6u1sY5D: return $this->setCriteria("\x6d\151\x72\162\157\x72\x5f\x65\155\x61\x69\x6c", $mirrorEmail)->delete(); goto mvW1469V; AMcx5o3i: OeGEM4Y5: goto H6u1sY5D; mvW1469V: } }

<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:20              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\Config; use GDPlayer\Model\User; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto i3dmVk01; e1LKEvj2: Views::adminValidation(); goto oME3F602; j5LQitnC: eRbb74Rt: goto LbNSoUOl; qITGHOdk: $settings["\x75\x73\x65\162\x5f\154\151\x73\x74"] = (new User())->get(["\151\x64", "\x6e\141\155\x65"]); goto UCpZoWLj; LbNSoUOl: $settings = $config->getAll(); goto qITGHOdk; R7myN13k: $config->saveAll($_POST, $title); goto j5LQitnC; N43fefs7: $title = "\120\x75\x62\154\x69\x63\40\123\145\x74\164\x69\x6e\147\x73"; goto VsHCDrre; i3dmVk01: session_write_close(); goto e1LKEvj2; UCpZoWLj: $settingsDir = App::TEMPLATES_PATH . "\x62\141\143\153\x65\x6e\x64\57\x73\x65\x74\x74\x69\x6e\x67\163\57"; goto ACiU3rEW; oME3F602: $config = new Config(); goto N43fefs7; VsHCDrre: if (!($_SERVER["\122\x45\x51\x55\105\x53\124\137\115\105\x54\x48\x4f\104"] === "\x50\117\123\124")) { goto eRbb74Rt; } goto R7myN13k; ACiU3rEW: echo HTML::renderTemplate($settingsDir . "\x77\x72\141\160\160\145\162\x2e\x74\x77\151\147", ["\x63\x6c\x65\141\x72\103\141\143\x68\x65" => (int) ($_GET["\x63\154\145\x61\x72\x43\141\143\150\145"] ?? 0), "\x74\151\x74\x6c\145" => $title, "\x66\157\x72\155" => HTML::loadTemplate($settingsDir . "\x66\x6f\162\155\163\57\160\x75\142\154\x69\143\56\x74\167\x69\x67"), "\146\157\162\x6d\x5f\x64\x61\164\141" => $settings], false);

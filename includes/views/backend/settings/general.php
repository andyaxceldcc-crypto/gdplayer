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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\BinFile; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto hUHxd0RO; rNv81tZg: $config->saveAll($_POST, $title); goto LpBhCPLC; LpBhCPLC: oNGjq6lr: goto wn_WsUzx; wn_WsUzx: $settings = $config->getAll(); goto zSjAJXVv; oT206mu3: $settingsDir = App::TEMPLATES_PATH . "\x62\141\x63\x6b\145\156\144\x2f\x73\x65\x74\164\x69\x6e\147\163\57"; goto fcwO_FzB; pe7o5BGo: $settings["\x74\x69\x6d\x65\172\x6f\x6e\x65\x5f\x6c\x69\163\x74"] = (new BinFile())->getTimezoneList(); goto oT206mu3; hhN0P_0p: updateServerConfigByCacheMode($cacheMode); goto rNv81tZg; iOJb8tzj: $title = "\x47\x65\x6e\145\162\x61\x6c\40\x53\x65\x74\164\151\x6e\x67\x73"; goto E5v0UHai; aOlPx5wC: $settings["\x6d\x61\151\x6e\137\x73\x69\x74\145"] = BASE_URL; goto XllS78SA; pGDjGrGc: $config = new Config(); goto iOJb8tzj; zSjAJXVv: if (!empty($settings["\x6d\141\151\156\x5f\163\x69\x74\x65"])) { goto Tv79K_5a; } goto aOlPx5wC; XllS78SA: Tv79K_5a: goto pe7o5BGo; hUHxd0RO: session_write_close(); goto WybUW_h6; E5v0UHai: if (!($_SERVER["\x52\105\121\125\105\123\x54\x5f\115\105\x54\x48\117\104"] === "\120\117\x53\x54")) { goto oNGjq6lr; } goto OAa4rgJh; OAa4rgJh: $cacheMode = $_POST["\x63\x61\143\x68\145\x5f\155\x6f\x64\x65"] ?? ''; goto hhN0P_0p; WybUW_h6: Views::adminValidation(); goto pGDjGrGc; fcwO_FzB: echo HTML::renderTemplate($settingsDir . "\x77\x72\x61\x70\x70\145\x72\56\x74\x77\x69\147", ["\x63\154\145\141\162\x43\141\143\150\145" => (int) ($_GET["\143\154\145\141\162\103\141\143\x68\145"] ?? 0), "\x74\151\164\x6c\x65" => $title, "\x66\x6f\x72\x6d" => HTML::loadTemplate($settingsDir . "\x66\x6f\x72\155\x73\x2f\x67\145\156\x65\x72\x61\x6c\56\164\167\151\x67"), "\146\x6f\x72\155\x5f\x64\141\164\x61" => $settings], false);

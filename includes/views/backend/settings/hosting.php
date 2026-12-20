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
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\BinFile; use GDPlayer\Config\Config; use GDPlayer\Presentation\HTML; use GDPlayer\Presentation\Views; goto npXfFWEQ; ymFYrCbV: $binFile = new BinFile(); goto lOH1n3Ah; npXfFWEQ: session_write_close(); goto XuVbAJXn; JemNbvWr: asort($supportedSites); goto q23VhgIr; R2Aefu8A: $settings = $config->getAll(); goto ymFYrCbV; JpoOw71N: $config = new Config(); goto xStb3ZtQ; d_dx2Svv: $downloadUrls = $binFile->getDownloadUrls(); goto iFhi09vL; iFhi09vL: $supportedSites = $binConfig->getHostList(); goto JemNbvWr; xStb3ZtQ: $title = "\x48\157\163\x74\151\156\x67\40\123\x65\164\164\151\x6e\x67\163"; goto kUKWBCp1; kUKWBCp1: if (!($_SERVER["\122\x45\121\x55\x45\x53\x54\x5f\x4d\x45\124\110\117\104"] === "\x50\x4f\x53\x54")) { goto s34GMGj6; } goto FFKsmjXU; q23VhgIr: $settingsDir = App::TEMPLATES_PATH . "\142\x61\x63\153\145\156\x64\57\163\x65\x74\x74\151\x6e\x67\163\57"; goto R52zgwZ2; lOH1n3Ah: $customHostnames = array_merge($binFile->getCustomHostnames(), customJsonDecode($settings["\x63\165\x73\164\x6f\155\x2d\150\x6f\x73\x74\156\x61\155\145\x73"] ?? "\x7b\x7d")); goto d_dx2Svv; GSXwyfzv: $binConfig = new BinFile(); goto JpoOw71N; FFKsmjXU: $config->saveAll($_POST, $title); goto Ox6GXLnn; XuVbAJXn: Views::adminValidation(); goto GSXwyfzv; Ox6GXLnn: s34GMGj6: goto R2Aefu8A; R52zgwZ2: echo HTML::renderTemplate($settingsDir . "\x77\x72\x61\x70\160\x65\x72\x2e\164\x77\x69\x67", ["\x63\x6c\x65\x61\162\x43\141\x63\x68\145" => (int) ($_GET["\143\154\145\x61\162\103\141\x63\150\x65"] ?? 0), "\x74\151\164\154\x65" => $title, "\x66\157\162\x6d" => HTML::loadTemplate($settingsDir . "\x66\x6f\x72\x6d\163\x2f\x68\x6f\163\x74\x69\156\x67\56\x74\x77\x69\x67"), "\146\157\x72\x6d\x5f\x64\x61\164\x61" => ["\x62\x61\x73\x65\x5f\165\x72\154" => BASE_URL, "\143\165\163\x74\x6f\155\137\156\x61\x6d\145\x73" => customJsonDecode($settings["\x63\165\x73\x74\157\155\x5f\x6e\141\x6d\x65\x73"] ?? "\x7b\175"), "\163\x75\160\160\x6f\x72\164\x65\144\x5f\x73\x69\x74\145\163" => $supportedSites, "\163\165\x70\160\x6f\x72\x74\145\144\137\144\157\155\x61\x69\156\163" => $customHostnames, "\144\x6f\167\156\x6c\x6f\x61\144\x5f\165\162\x6c\163" => $downloadUrls, "\x73\x65\x74\164\151\156\147\163" => $settings]], false);

<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:13              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Config\App; use GDPlayer\Config\Config; use GDPlayer\Presentation\Views; use GDPlayer\Service\Background; register_shutdown_function(function (): void { goto uGgTUaEa; bYdtSekT: J2tr4mAw: goto OXEbpirM; OXEbpirM: MUTZoKBr: goto UGkOBmtz; Wlt2DQWO: $background = new Background(); goto CtdaVcjX; CtdaVcjX: foreach ($process as $name) { $background->stopProcessByName($name); xoWJ7v7Y: } goto bYdtSekT; uGgTUaEa: if (!(App::DB_VERSION !== (int) (new Config())->get("\165\x70\x64\141\x74\x65\144"))) { goto MUTZoKBr; } goto lEV1OjUG; lEV1OjUG: $process = ["\x62\147\137\x67\x65\x6e\x65\162\x61\154\56\x70\150\x70", "\x62\x67\137\x67\x64\162\x69\166\145\56\x70\x68\160", "\x62\147\137\144\x6f\167\x6e\154\157\x61\x64\x2e\160\150\x70", "\x62\x67\x5f\144\157\167\x6e\154\x6f\x61\144\x5f\141\x72\151\x61\x32\x63\56\160\x68\160"]; goto Wlt2DQWO; UGkOBmtz: }); spl_autoload_register(function (string $class): void { goto JYT_o8Ul; zGz7KhCO: $classFile = $localCache[$class]; goto cGFNiSj3; J_mwh3YQ: sDV15zic: goto zGz7KhCO; cGFNiSj3: PymFJwZ2: goto r7VCQSm2; r7VCQSm2: if (!file_exists($classFile)) { goto ssd2q_xv; } goto AmfQIeld; QDUS2NBA: goto PymFJwZ2; goto J_mwh3YQ; wbpvFX9s: static $localCache = []; goto unwzb6iY; zY5seFjB: ssd2q_xv: goto iirxk7ab; B4igyeND: return; goto ZcOwugyo; ZcOwugyo: B6QLtOyc: goto wbpvFX9s; unwzb6iY: if (isset($localCache[$class])) { goto sDV15zic; } goto FAzBmN11; FAzBmN11: $classFile = App::INCLUDES_PATH . str_replace("\x47\x44\120\154\x61\x79\x65\162", "\143\154\x61\x73\163\x65\163", $class) . "\x2e\160\150\160"; goto fhKs0NF7; fhKs0NF7: $localCache[$class] = $classFile; goto QDUS2NBA; JYT_o8Ul: if (!(!str_contains($class, "\x47\x44\x50\154\x61\171\x65\162\134\110\157\x73\x74\x69\x6e\x67") || class_exists($class, false))) { goto B6QLtOyc; } goto B4igyeND; AmfQIeld: Views::requireFile($classFile); goto zY5seFjB; iirxk7ab: });

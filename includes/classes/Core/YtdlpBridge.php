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
 declare (strict_types=1); namespace GDPlayer\Core; use GDPlayer\Config\App; use GDPlayer\Logging\Logger; final class YtdlpBridge extends \GDPlayer\Helper\CoreHelper { public function __construct(string $url = '') { goto UNsYiEKo; N5FwLQBW: $this->tracks = $ytdlp->getTracks(); goto T9E2ho9h; Lgb5P87D: GLu2Byd8: goto tAKfm22R; T9E2ho9h: $this->referer = $ytdlp->getReferer(); goto VC088Xhy; fRH2XV70: jWO31T3d: goto xUXU1kOQ; YvsB0Q73: Logger::log("\x59\164\144\x6c\x70\x20\x63\x6c\141\x73\163\40\144\x6f\x65\x73\40\x6e\157\164\40\x65\170\x69\163\164\163"); goto OVClL2RR; CTY33thD: $this->image = $ytdlp->getImage(); goto N5FwLQBW; tAKfm22R: $ytdlp = new \GDPlayer\Hosting\Ytdlp($url); goto QcAEfVPi; E48qi28N: $this->title = $ytdlp->getTitle(); goto CTY33thD; VC088Xhy: $this->status = $ytdlp->getStatus(); goto fRH2XV70; OVClL2RR: goto jWO31T3d; goto Lgb5P87D; QcAEfVPi: $this->sources = $ytdlp->getSources(); goto E48qi28N; UNsYiEKo: parent::__construct(); goto IXKRs19j; IXKRs19j: if (\class_exists(\GDPlayer\Hosting\Ytdlp::class)) { goto GLu2Byd8; } goto YvsB0Q73; xUXU1kOQ: } public function __debugInfo(): array { return App::info(); } }

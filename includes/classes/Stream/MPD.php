<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:18              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Stream; use GDPlayer\Helper\StreamHelper; final class MPD extends Stream { use MPDParser; protected bool $isMPD = true; public function __construct(string $vHost = '', string $vID = '', string $url = '', string $cacheMode = "\x70\x68\x70", int $cacheTimeout = 3600) { $this->ampQry = "\46\141\155\x70\73"; parent::__construct($vHost, $vID, $url, $cacheMode, $cacheTimeout); } public function playlistStream(): void { goto e_BnOEZK; RHNTXAf7: $this->playlistParser($content); goto cIiB_0Dj; ypiTyDP8: $this->isLive = \str_contains(\strtolower($content), \strtolower("\x74\171\x70\145\75\42\144\171\x6e\x61\155\x69\143\x22")); goto mUglvQWW; LN0F8dJU: goto gqSe2HoQ; goto lzgLD00P; eUarj1Dg: if (!$originalContent) { goto BmKxrbOq; } goto BGlu4HGa; dE0Z7XAd: $content = $cache; goto F0ACgR2b; mUglvQWW: gqSe2HoQ: goto fd7SHKoH; PTxlWhsc: $content = $this->repairMPD($content); goto IO9Ln2P3; IO9Ln2P3: if ($this->isLive) { goto Mm2l28V_; } goto gDmT1lhr; gDmT1lhr: \createFile($this->cacheFile, $content); goto U0zlShNO; lzgLD00P: p32ctiRK: goto dE0Z7XAd; akY5fa9n: return; goto amDpHJWB; rqk0uaYS: if ($cache) { goto p32ctiRK; } goto PtXLKhFj; amDpHJWB: x9QDAWaH: goto PTxlWhsc; EGRAslZa: echo StreamHelper::createResponseError(404); goto akY5fa9n; U0zlShNO: Mm2l28V_: goto RHNTXAf7; PtXLKhFj: $originalContent = $this->getMasterContent(); goto eUarj1Dg; F0ACgR2b: $this->responseHeaders[] = "\130\55\x43\x61\x63\150\145\x3a\x20\x48\x49\x54"; goto ypiTyDP8; fd7SHKoH: if (!(\trim($content) === '')) { goto x9QDAWaH; } goto EGRAslZa; BGlu4HGa: $content = $this->parseMPD($originalContent); goto f6YJoHPR; u0FGMoc_: $cache = \getFileContent($this->cacheFile, "\162"); goto rqk0uaYS; f6YJoHPR: BmKxrbOq: goto LN0F8dJU; e_BnOEZK: $content = ''; goto u0FGMoc_; cIiB_0Dj: } }

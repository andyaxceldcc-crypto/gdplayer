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
 declare (strict_types=1); namespace GDPlayer\Stream; use GDPlayer\Helper\StreamHelper; final class HLS extends Stream { use HLSParser; protected bool $isMP4 = false; protected bool $isMPD = false; public function __construct(string $vHost = '', string $vID = '', string $url = '', string $cacheMode = "\x70\150\160", int $cacheTimeout = 3600) { $this->ampQry = "\x26"; parent::__construct($vHost, $vID, $url, $cacheMode, $cacheTimeout); } public function playlistStream(): void { goto QKJE6Ama; Wn4zwVWO: $originalContent = $this->getMasterContent(); goto wCqyvjgr; zItDy1g_: goto mHbhhD12; goto y6rqt7fA; slRE33Pt: $cache = \getFileContent($this->cacheFile, "\x72"); goto TscHYJYa; aVh8ZLtf: KxcqyrHL: goto iFFomZ63; N5Ebxdcu: LnWoCt5D: goto mO8VQjlX; iFFomZ63: $this->playlistParser($this->modifyMasterContent($content)); goto D1ozXCKz; FwUq7RQe: echo StreamHelper::createResponseError(404); goto rZBllHtR; YGyBB8Cf: mHbhhD12: goto o5W433cJ; lTlrw_qY: $content = $this->parsePlaylist($originalContent, \str_contains($originalContent, $this->extInf) ? $this->hlsSeparator : $this->tsSeparator); goto b_a2rCTw; rZBllHtR: return; goto N5Ebxdcu; TscHYJYa: if ($cache) { goto RTTw2ukY; } goto Wn4zwVWO; mO8VQjlX: if ($this->isLive) { goto KxcqyrHL; } goto LQMfkPWv; y6rqt7fA: RTTw2ukY: goto X3EtcCiu; LQMfkPWv: \createFile($this->cacheFile, $content); goto aVh8ZLtf; DYgXahnf: $this->isLive = \str_contains($content, "\x23\x45\x58\124\111\x4e\106") && !\str_contains($content, "\x23\105\x58\124\55\130\x2d\x45\x4e\104\x4c\x49\x53\124"); goto YGyBB8Cf; o5W433cJ: if (!(\trim($content) === '')) { goto LnWoCt5D; } goto FwUq7RQe; QKJE6Ama: $content = ''; goto slRE33Pt; b_a2rCTw: IXn2G5nk: goto zItDy1g_; OMxEAeEs: $this->responseHeaders[] = "\130\55\x43\x61\143\x68\145\72\40\110\111\x54"; goto DYgXahnf; X3EtcCiu: $content = $cache; goto OMxEAeEs; wCqyvjgr: if (!$originalContent) { goto IXn2G5nk; } goto lTlrw_qY; D1ozXCKz: } }

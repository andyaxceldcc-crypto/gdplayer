<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:16              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Hosting; use GDPlayer\Config\App; final class Vidmoly extends \GDPlayer\Core\XVFSParser { protected string $baseURL = "\x68\x74\164\x70\163\x3a\57\57\166\151\144\x6d\x6f\154\171\56\142\x69\x7a\x2f"; public function __construct(string $id = '') { goto fb6JatRX; dFQaWwX8: LNIp8BrH: goto HiOdcovX; iVwMKwYr: if (!$tracks) { goto LNIp8BrH; } goto Myk7zlBh; cyHXu3Ca: parent::__construct($id); goto SY4d8UUz; HiOdcovX: OvlhTpz9: goto x0M4VVzy; SY4d8UUz: if (empty($this->cfTracks)) { goto OvlhTpz9; } goto lJp6yUhx; Myk7zlBh: foreach ($tracks as $tr) { goto cVqNhy1e; j0K0ehrk: $this->filmstrip = $this->baseURL . \ltrim($tr["\146\x69\x6c\145"], App::SLASH); goto ttfPhoET; B69YHkBp: Yu3bLMES: goto wzdaw3uO; ttfPhoET: co1vlsQZ: goto B69YHkBp; GokstTdp: Ca2xv__u: goto j0K0ehrk; lv28n_jv: $this->tracks[] = ["\x66\x69\154\x65" => $this->baseURL . \ltrim($tr["\146\x69\x6c\145"], App::SLASH), "\154\x61\142\x65\154" => $tr["\x6c\x61\142\x65\154"]]; goto pTQAoxwT; pTQAoxwT: goto co1vlsQZ; goto GokstTdp; cVqNhy1e: if (isset($tr["\153\151\156\144"]) && $tr["\153\x69\156\144"] === "\x74\150\165\155\142\156\141\151\154\x73") { goto Ca2xv__u; } goto lv28n_jv; wzdaw3uO: } goto OU3lHMGS; OU3lHMGS: cXLVkw3m: goto dFQaWwX8; fb6JatRX: $this->url = $this->baseURL . "\x65\x6d\x62\x65\x64\55" . $id . "\56\x68\x74\155\154"; goto cyHXu3Ca; lJp6yUhx: $tracks = $this->jsConverter->convertToArray($this->cfTracks); goto iVwMKwYr; x0M4VVzy: } }

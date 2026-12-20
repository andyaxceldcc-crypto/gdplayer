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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Vudeo extends \GDPlayer\Core\Extractor { protected string $baseURL = "\x68\164\164\160\163\x3a\x2f\57\166\165\x64\145\157\56\x77\x73\57"; public function __construct(string $id = '') { goto OUrFViPb; Xju3nV7R: $this->curlRequest($this->url, [], function ($response): void { goto FpmmM7F5; PtiGk515: $this->title = \getStringBetween($response, "\x74\x69\164\x6c\145\72\x20\x22", "\42"); goto lU2Sy5fH; N327p0FW: xTS9ua9Y: goto YR94IjNj; FpmmM7F5: $videoUrl = \getStringBetween($response, "\163\157\x75\x72\x63\145\163\72\x20\133\x22", "\x22"); goto B1Msky1r; lU2Sy5fH: $this->sources[] = ["\x66\151\x6c\x65" => $videoUrl, "\x74\x79\x70\x65" => "\x76\151\144\x65\157\x2f\155\x70\64", "\154\x61\142\x65\x6c" => "\117\162\151\147\x69\156\141\154"]; goto N327p0FW; W7V429Mi: $this->image = \getStringBetween($response, "\x70\157\x73\164\145\162\x3a\x20\x22", "\42"); goto PtiGk515; L6qOnudW: $this->status = "\x6f\x6b"; goto W7V429Mi; B1Msky1r: if (!\validateUrl($videoUrl)) { goto xTS9ua9Y; } goto L6qOnudW; YR94IjNj: }); goto iqK8gNwV; annjM31h: parent::__construct($id); goto Xju3nV7R; OUrFViPb: $this->url = $this->baseURL . "\145\155\142\x65\144\55" . $id . "\x2e\x68\164\155\154"; goto annjM31h; iqK8gNwV: } }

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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Turboviplay extends \GDPlayer\Core\Extractor { protected string $baseURL = "\150\164\164\160\163\x3a\57\57\x65\155\x74\x75\162\142\x6f\x76\x69\144\x2e\x63\x6f\155\57"; public function __construct(string $id = '') { parent::__construct($id); $this->curlRequest($this->baseURL . "\164\x2f" . $id, [], function (string $response = ''): void { goto Wda0Avz4; cRBe4h1m: $this->image = \trim(\getStringBetween($response, "\165\x72\x6c\120\157\x73\x74\145\x72\x20\x3d\x20\x27", "\47")); goto UmhnpjeP; sVQtu7hw: $this->sources[] = ["\x66\x69\154\145" => $videoURL, "\x74\171\160\x65" => \str_contains($videoURL, "\x6d\63\165") ? $this->hlsType : $this->videoType, "\154\141\142\145\154" => "\x4f\x72\x69\147\151\x6e\x61\x6c"]; goto xqWwfKD1; gq5MdL0I: if (!\validateUrl($videoURL)) { goto JNgdjtD7; } goto zz4dsjoO; pW2gIfvy: $this->referer = "\150\164\164\160\x73\72\57\57" . $domainEmbed[0] . "\x2f"; goto UkKc21IR; UkKc21IR: jSFr0STt: goto gq5MdL0I; UmhnpjeP: $this->title = \trim(\getStringBetween($response, "\164\x69\164\x6c\x65\x3e", "\x3c\x2f\164\x69\164\x6c\145")); goto sVQtu7hw; xqWwfKD1: JNgdjtD7: goto o3vdPDVD; zz4dsjoO: $this->status = "\x6f\x6b"; goto cRBe4h1m; Wda0Avz4: $videoURL = \trim(\getStringBetween($response, "\165\162\154\120\154\x61\171\40\x3d\40\x27", "\47")); goto uEOfA4wp; uEOfA4wp: $domainEmbed = \array_values(\array_filter(\array_map(trim(...), \explode("\x2c", \getStringBetween($response, "\144\157\155\141\151\x6e\105\155\142\145\144\x20\75\x20\42", "\x22"))))); goto czODweGs; czODweGs: if (!(!empty($domainEmbed[0]) && $domainEmbed[0] !== "\x6e\157")) { goto jSFr0STt; } goto pW2gIfvy; o3vdPDVD: }); } }

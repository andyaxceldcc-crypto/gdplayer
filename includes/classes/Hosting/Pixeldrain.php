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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Pixeldrain extends \GDPlayer\Core\Extractor { protected string $baseURL = "\150\164\164\x70\163\72\x2f\57\160\151\170\x65\x6c\x64\162\141\x69\156\56\143\157\x6d\57\141\160\151\x2f\146\x69\x6c\x65\57"; public function __construct(string $id) { goto ozHbFgrV; hr_tjkKe: $this->status = "\x6f\x6b"; goto RWUry61p; ozHbFgrV: parent::__construct($id); goto YV7a3zxs; GpOZ0bGI: $this->sources[] = ["\x66\x69\x6c\x65" => $apiUrl, "\x74\x79\x70\145" => $this->videoType, "\154\141\x62\x65\x6c" => "\117\162\x69\x67\x69\x6e\141\154"]; goto plPHaJah; YV7a3zxs: $apiUrl = $this->baseURL . $id; goto hr_tjkKe; plPHaJah: $this->curlRequest($apiUrl . "\57\x69\156\146\x6f", [], function ($response): void { goto nRxhEHzb; hSN8fHSl: if (empty($arr["\x6e\141\x6d\x65"])) { goto JrUe3xuV; } goto cNd0MJkg; nRxhEHzb: $arr = \customJsonDecode($response); goto hSN8fHSl; cNd0MJkg: $this->title = $arr["\156\141\155\145"]; goto fPHnN97r; fPHnN97r: JrUe3xuV: goto HMEVr06D; HMEVr06D: }); goto X4oMrq1w; RWUry61p: $this->image = $apiUrl . "\x2f\164\150\165\155\x62\156\141\x69\154"; goto GpOZ0bGI; X4oMrq1w: } }

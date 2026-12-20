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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Hxfile extends \GDPlayer\Core\Extractor { protected string $baseURL = "\150\164\164\160\163\72\57\x2f\x68\170\x66\x69\x6c\145\56\143\x6f\57"; protected bool $usingProxy = true; public function __construct(string $id = '') { goto UKVPkA8f; EfYVO7yz: $this->curlRequest($this->referer, [], function ($response): void { $this->title = \trim(\getStringBetween($response, "\144\146\x69\x6c\x65\156\141\155\145\x22\76", "\x3c")); $this->image = \trim(\getStringBetween($response, "\162\157\x75\x6e\x64\145\144\42\x20\163\162\x63\x3d\x22", "\42")); }); goto B6_qhQ6P; ngxU38Ym: foreach ($arr["\141\152\141\x78\x52\x65\x71\165\x65\163\x74\163"] as $dt) { goto UOFSbDyr; UOFSbDyr: if (!($dt["\164\x79\160\x65"] === "\115\145\x64\x69\141")) { goto ovrTSnyy; } goto xJCtSKyl; k9V5uIPR: ovrTSnyy: goto qzwYDi2f; qzwYDi2f: Pizyavmu: goto KcbG3D4n; xJCtSKyl: $this->sources[] = ["\x66\151\x6c\x65" => $dt["\165\162\x6c"], "\164\x79\x70\x65" => $this->videoType, "\154\x61\142\145\154" => "\117\162\x69\147\151\x6e\x61\x6c"]; goto y8n0rsMP; y8n0rsMP: goto yJknsvrf; goto k9V5uIPR; KcbG3D4n: } goto y_StC1bD; K_tFEHqJ: $this->referer = $this->baseURL . $this->id; goto dXGgJPY9; F3n15276: $this->status = "\157\x6b"; goto ngxU38Ym; UKVPkA8f: parent::__construct($id); goto K_tFEHqJ; B6_qhQ6P: JJNmEbJs: goto xxBtFnVM; y_StC1bD: yJknsvrf: goto EfYVO7yz; dXGgJPY9: $arr = $this->chrome->setReferer($this->referer)->setUserLanguage($this->userLanguage)->setUserAgent($this->userAgent)->execPersistent($this->baseURL . "\145\155\x62\145\x64\55" . $this->id . "\x2e\x68\164\155\154", "\150\x78\146\x69\x6c\145\x2d" . \keyFilter($this->id)); goto mE5Oj7hf; mE5Oj7hf: if (empty($arr["\x61\x6a\141\x78\x52\x65\161\x75\145\163\164\x73"])) { goto JJNmEbJs; } goto F3n15276; xxBtFnVM: } }

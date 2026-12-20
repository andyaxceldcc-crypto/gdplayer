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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Navertv extends \GDPlayer\Core\Extractor { protected string $baseURL = "\x68\164\164\160\x73\72\57\57\x74\166\x2e\156\141\x76\145\162\56\x63\157\x6d\x2f"; public function __construct(string $id = '') { goto uIU25OBm; uD1uoOMY: wtmap3SM: goto L3WYY_6q; bsBAhVpd: if (empty($arr["\150\x74\155\x6c"])) { goto wtmap3SM; } goto jdZOaafB; L3WYY_6q: if (empty($arr["\x61\x6a\141\170\122\145\x71\165\x65\x73\164\x73"][0]["\165\x72\x6c"])) { goto vSeb6TXq; } goto wyF1F1to; jdZOaafB: $html = \htmlspecialchars_decode($arr["\x68\x74\155\x6c"], \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5); goto M0THahXq; uIU25OBm: parent::__construct($id); goto FogD9QkT; FogD9QkT: $this->url = $this->baseURL . $this->id; goto gNb3YlTn; hZY2fNEg: $this->sources[] = ["\x66\151\x6c\x65" => \trim($arr["\141\152\x61\x78\122\145\161\165\145\163\164\163"][0]["\165\162\x6c"]), "\x6c\x61\142\145\154" => "\117\x72\x69\x67\151\x6e\x61\x6c", "\x74\x79\x70\145" => $this->hlsType]; goto T08wP4aY; T08wP4aY: vSeb6TXq: goto SUa9rm9p; gNb3YlTn: $arr = $this->chrome->setUserLanguage($this->userLanguage)->setUserAgent($this->userAgent)->execPersistent($this->url, "\x6e\x61\166\145\x72\164\x76\55" . \keyFilter($this->id)); goto bsBAhVpd; M0THahXq: $this->title = \getStringBetween($html, "\x3c\164\x69\164\x6c\145\x3e", "\74\57\164\x69\x74\154\x65\76"); goto nNOML0Qc; wyF1F1to: $this->status = "\x6f\153"; goto hZY2fNEg; nNOML0Qc: $this->image = \getStringBetween($html, "\164\x68\x75\155\142\156\x61\151\x6c\111\155\x61\x67\x65\x55\x72\154\42\x3a\x22", "\42"); goto uD1uoOMY; SUa9rm9p: } }

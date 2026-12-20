<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:15              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Cloudmailru extends \GDPlayer\Core\Extractor { public function __construct(string $id = '') { goto OzIrwsAv; dHLBykmc: $this->sources[] = ["\146\x69\x6c\x65" => $data["\141\x6a\141\170\x52\x65\161\x75\x65\x73\x74\x73"][0]["\165\162\x6c"], "\x74\x79\160\x65" => $this->hlsType, "\x6c\141\x62\x65\x6c" => "\117\162\x69\147\x69\156\x61\154"]; goto o2YevKhA; DZUq7mJi: $this->image = "\x68\x74\x74\x70\x73\72\57\57\164\x68\x75\x6d\x62\56\143\x6c\157\x75\144\x2e\x6d\x61\x69\154\56\x72\165\57\167\x65\142\154\151\156\153\57\164\x68\x75\155\142\57\166\170\167\60\57" . \ltrim(\str_replace("\x70\x75\142\x6c\151\143\x2f", '', $id), "\57"); goto dHLBykmc; SGmoq_17: $this->title = \getStringBetween($data["\x68\164\155\154"] ?? '', "\42\156\x61\155\145\42\72\x22", "\x22\54"); goto DZUq7mJi; ZmlrKE0P: if (empty($data["\141\x6a\141\170\x52\x65\161\x75\145\163\164\x73"][0]["\165\x72\x6c"])) { goto iJvivPq7; } goto MjdATiOH; YzdXWPA_: $url = "\x68\164\164\160\x73\72\57\x2f\143\x6c\x6f\165\144\x2e\x6d\141\x69\x6c\56\162\x75\57" . \ltrim($id, "\x2f"); goto QUWq0wjD; OzIrwsAv: parent::__construct($id); goto YzdXWPA_; QUWq0wjD: $data = $this->chrome->setUserAgent($this->userAgent)->setUserLanguage($this->userLanguage)->execPersistent($url, \keyFilter("\x63\x6c\157\165\144\x6d\141\151\154\162\165\55" . $id)); goto ZmlrKE0P; MjdATiOH: $this->status = "\157\x6b"; goto SGmoq_17; o2YevKhA: iJvivPq7: goto YEOcInnf; YEOcInnf: } }

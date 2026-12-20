<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:17              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Yourupload extends \GDPlayer\Core\Extractor { protected string $baseURL = "\x68\x74\164\x70\x73\x3a\57\57\167\x77\x77\x2e\x79\157\165\x72\165\160\154\x6f\x61\144\x2e\143\157\x6d\x2f"; public function __construct(string $id = '') { parent::__construct($id); $this->curlRequest($this->baseURL . "\x65\155\142\x65\144\x2f" . $id, [], function ($response): void { goto nGuwoHJw; N9cjlfcQ: $sources = [["\x66\x69\x6c\145" => $video, "\x74\x79\x70\x65" => $this->videoType, "\154\x61\142\x65\154" => "\117\162\151\x67\151\156\141\154"]]; goto gyrxuZuO; CxXijCRL: if (!\validateUrl($video)) { goto O30MvuNR; } goto MWz8hGW9; QChUaBza: $this->title = \getStringBetween($response, "\164\x69\x74\x6c\145\42\x20\x63\157\156\x74\145\x6e\164\x3d\42", $close); goto CxXijCRL; gyrxuZuO: $this->sources = $this->getNewSources($sources); goto ycTJ9q9c; B6X7MqMq: $video = \getStringBetween($response, "\166\151\144\145\x6f\42\40\x63\157\156\x74\145\x6e\164\x3d\x22", $close); goto rQJnRn20; nGuwoHJw: $close = "\42"; goto B6X7MqMq; ycTJ9q9c: O30MvuNR: goto J_piLj0J; MWz8hGW9: $this->status = "\x6f\153"; goto N9cjlfcQ; rQJnRn20: $this->image = \getStringBetween($response, "\151\155\x61\x67\x65\42\40\x63\x6f\x6e\x74\x65\x6e\x74\x3d\42", $close); goto QChUaBza; J_piLj0J: }); } }

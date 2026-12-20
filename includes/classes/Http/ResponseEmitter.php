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
 declare (strict_types=1); namespace GDPlayer\Http; use Psr\Http\Message\ResponseInterface; class ResponseEmitter { public static function emit(ResponseInterface $response): void { goto jqxtUb1E; Xxd14D8T: echo $buffer; goto BEr5nKBs; KSGu0Rvj: echo (string) $body; goto bCk_qk1t; o2g3k1Xx: $buffer = $body->read(65535); goto Xxd14D8T; w2pYxq6b: HM5Baq_n: goto UNv0jzfh; dQuLtmOa: goto HM5Baq_n; goto fB2MnTqe; KgQ6KIis: ipPac5rU: goto r8R021Xw; h4udvKmm: WT61nAFI: goto f3D8ZoZ0; UNv0jzfh: ObEbLDcM: goto K5pPdBkx; ez0pN1rt: ePrDMt2l: goto Y2pThb1O; jqxtUb1E: if (!\headers_sent()) { goto tuBcsujY; } goto ztRLRixp; f3D8ZoZ0: jVXMIQmI: goto ZMyX2BeF; W2ua1m0a: foreach ($response->getHeaders() as $name => $values) { goto iucQG3JL; iucQG3JL: $first = true; goto MONC_Ve3; MONC_Ve3: foreach ($values as $value) { goto X4e9u1hj; X4e9u1hj: \header(\sprintf("\45\163\x3a\40\x25\x73", $name, $value), $first); goto p8KMjVyN; aQwnKEmm: J6fcDitx: goto NAC7HJC3; p8KMjVyN: $first = false; goto aQwnKEmm; NAC7HJC3: } goto LXLmU69f; LXLmU69f: SpKVsEcj: goto D266YDGk; D266YDGk: lKCF5_Ro: goto nowjbag_; nowjbag_: } goto KgQ6KIis; fB2MnTqe: wq0fNeg5: goto SA1RTe0F; Vcww7Opt: if (!$body->isSeekable()) { goto ePrDMt2l; } goto WwnnApLc; SA1RTe0F: goto jVXMIQmI; goto w2pYxq6b; HOrWowfi: tuBcsujY: goto X0C0Xx0K; BEr5nKBs: if (!(\connection_status() !== \CONNECTION_NORMAL)) { goto wq0fNeg5; } goto dQuLtmOa; Y2pThb1O: if ($body->isReadable()) { goto WT61nAFI; } goto KSGu0Rvj; ZMyX2BeF: if ($body->eof()) { goto HM5Baq_n; } goto o2g3k1Xx; ztRLRixp: return; goto HOrWowfi; bCk_qk1t: goto ObEbLDcM; goto h4udvKmm; WwnnApLc: $body->rewind(); goto ez0pN1rt; r8R021Xw: $body = $response->getBody(); goto Vcww7Opt; X0C0Xx0K: \header(\sprintf("\110\x54\124\120\57\45\x73\40\x25\x64\x20\45\163", $response->getProtocolVersion(), $response->getStatusCode(), $response->getReasonPhrase()), true, $response->getStatusCode()); goto W2ua1m0a; K5pPdBkx: } }

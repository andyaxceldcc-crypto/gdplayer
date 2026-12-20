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
 declare (strict_types=1); namespace GDPlayer\Hosting; final class Dropbox extends \GDPlayer\Core\Extractor { protected string $baseURL = "\150\x74\x74\x70\x73\x3a\x2f\57\x77\x77\167\x2e\x64\162\x6f\160\x62\x6f\170\56\143\157\155\x2f"; public function __construct(string $id = '') { goto miQooT_j; miQooT_j: \session_write_close(); goto aOOQCAUC; MTMskzcU: if (!\is_string($path)) { goto UR8rf2N7; } goto HDv9gA8d; HDv9gA8d: $this->title = \basename($path); goto Y7j15Ks4; f0wyrLJ4: if (\validateUrl($this->id)) { goto YSavIiAw; } goto Hjm0B4zU; AiVmvVKh: YSavIiAw: goto QNXY_Z1X; D8eeJIYv: $this->curlRequest($this->url, [], function (): void { goto gPR5UGy3; jOKV9W6i: $this->sources[] = ["\x66\x69\154\145" => \strtr(\rawurldecode($this->id), ["\x64\x6c\75\60" => "\x64\x6c\x3d\x31"]), "\164\171\x70\145" => $this->videoType, "\x6c\x61\x62\x65\x6c" => "\117\162\x69\x67\151\156\141\154"]; goto E89MAMhK; xXed0Rgp: if (\validateUrl($this->id) && \str_contains($this->id, "\144\154\75")) { goto vN9NdG4n; } goto BZ3Og01H; yUj0cDjJ: goto XrIUGJLn; goto CLiadMkJ; E89MAMhK: XrIUGJLn: goto ve7hW0t0; BZ3Og01H: $this->sources[] = ["\146\151\x6c\x65" => $this->url . "\x3f\x64\x6c\75\61", "\164\171\x70\x65" => $this->videoType, "\154\x61\x62\145\154" => "\x4f\x72\x69\x67\151\156\141\154"]; goto yUj0cDjJ; gPR5UGy3: $this->status = "\x6f\153"; goto xXed0Rgp; CLiadMkJ: vN9NdG4n: goto jOKV9W6i; ve7hW0t0: }); goto Nv0DJ551; C4lKuvcg: goto wiSrLkYi; goto AiVmvVKh; QNXY_Z1X: $this->url = $this->id; goto wc8ukw25; srSjkYAh: $path = \parse_url($this->url, \PHP_URL_PATH); goto MTMskzcU; wc8ukw25: wiSrLkYi: goto srSjkYAh; Y7j15Ks4: UR8rf2N7: goto D8eeJIYv; aOOQCAUC: parent::__construct($id); goto f0wyrLJ4; Hjm0B4zU: $this->url = $this->baseURL . "\x73\57" . $this->id; goto C4lKuvcg; Nv0DJ551: } }

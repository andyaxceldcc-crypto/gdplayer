<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:20              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); goto AIc_9dI2; OLyOUwyv: return; goto XLwiArgF; zqJz8LNj: updateServerConfigByCacheMode(trim($_POST["\x63\141\x63\x68\145\x5f\x6d\157\x64\145"])); goto yz_1gtFV; qXVNd22Z: if (!in_array(trim($_POST["\143\141\143\150\x65\x5f\x6d\157\144\145"]), $cacheModes, true)) { goto rjfbQl03; } goto zqJz8LNj; XLwiArgF: rNukEAj2: goto rqVYbf6b; uw1twRDD: echo json_encode(["\x73\x74\141\164\x75\163" => "\x66\x61\x69\x6c", "\155\145\x73\x73\141\x67\145" => "\101\143\x63\x65\163\163\40\x64\145\x6e\151\145\144"]); goto OLyOUwyv; eiGczYLA: header("\x63\x6f\156\x74\145\x6e\x74\x2d\x74\171\160\x65\72\x20\x61\160\x70\x6c\151\143\x61\164\x69\x6f\156\57\x6a\x73\x6f\x6e"); goto QhJIAox8; x6Ffy2O9: session_write_close(); goto eiGczYLA; AIc_9dI2: define("\111\123\137\123\x59\x4e\x43\x5f\x57\x45\102\x48\x4f\117\113", true); goto x6Ffy2O9; QhJIAox8: if (isAdmin()) { goto rNukEAj2; } goto uw1twRDD; yz_1gtFV: rjfbQl03: goto wrYHOlfA; rqVYbf6b: $cacheModes = ["\160\150\x70", "\x61\160\x61\x63\x68\x65", "\x6c\151\x74\145\x73\x70\145\x65\144", "\x6e\x67\x69\156\170"]; goto qXVNd22Z; wrYHOlfA: echo json_encode(["\x73\x74\141\x74\x75\x73" => "\x6f\153", "\155\145\163\163\141\x67\145" => "\114\157\x61\x64\40\x62\x61\x6c\141\156\143\x65\x72\x20\163\x65\x72\x76\145\x72\40\x63\x6f\156\146\151\x67\x20\x75\x70\144\141\x74\145\x64\x20\163\165\143\x63\x65\163\163\x66\x75\154\x6c\171\x2e"]);

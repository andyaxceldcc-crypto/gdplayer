<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.17  |
    |              on 2026-08-02 11:48:21              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/
 declare (strict_types=1); use GDPlayer\Service\Background; goto jNPeGNk2; RDlqRRDq: $loadavg = []; goto ROxw7zTt; F4gEQ_P_: if (!(\PHP_OS_FAMILY === "\114\x69\x6e\165\x78")) { goto o7rVXTKj; } goto EptmsHDf; nOmy8reN: header("\103\141\143\x68\x65\x2d\103\157\156\164\162\157\154\72\x20\156\157\55\x63\141\143\150\x65"); goto TkeJYror; EptmsHDf: $loadavg = sys_getloadavg(); goto HEIFGriO; EOVtoAdd: $memTotal = 0; goto F4gEQ_P_; bHAWAr8p: ignore_user_abort(false); goto nqx8tmqi; HEIFGriO: $lines = file("\x2f\160\x72\157\143\57\x6d\x65\155\x69\156\x66\157") ?: []; goto LT96V6Kg; jNPeGNk2: session_write_close(); goto hcPek6kV; ROxw7zTt: $memFree = 0; goto EOVtoAdd; TkeJYror: $connections = (new Background())->getActiveConnections(); goto RDlqRRDq; E0N_q8gZ: RmrUVVdN: goto ZLuw0COb; nqx8tmqi: header("\x43\157\156\x74\x65\x6e\x74\x2d\124\x79\x70\x65\72\x20\x61\x70\x70\x6c\151\143\141\164\x69\x6f\x6e\x2f\152\x73\x6f\156"); goto nOmy8reN; ZLuw0COb: o7rVXTKj: goto mYG7hjWk; LT96V6Kg: foreach ($lines as $line) { goto SV8vnYXe; SV8vnYXe: if (!str_starts_with($line, "\x4d\x65\155\x54\157\164\x61\154\72")) { goto RhmeZJ8T; } goto yNKUuawh; ZW8khQAM: if (!str_starts_with($line, "\x4d\145\155\101\166\141\151\x6c\x61\x62\x6c\x65\x3a")) { goto VxNCqxqc; } goto QnwfDe0a; QnwfDe0a: $memFree = (int) preg_replace("\x2f\x5c\x44\x2f", '', $line); goto tyRmj2Te; R_1TWSIw: RhmeZJ8T: goto ZW8khQAM; Y8tn9uC7: VpiqyqxC: goto sQTgK6R6; yNKUuawh: $memTotal = (int) preg_replace("\57\134\104\x2f", '', $line); goto R_1TWSIw; tyRmj2Te: VxNCqxqc: goto Y8tn9uC7; sQTgK6R6: } goto E0N_q8gZ; hcPek6kV: set_time_limit(0); goto bHAWAr8p; mYG7hjWk: echo json_encode(["\143\x6f\x6e\x6e\145\x63\x74\151\157\x6e\163" => $connections, "\143\x70\x75\x5f\x6c\x6f\x61\144\x5f\61\155" => $loadavg[0] ?? 0, "\x6d\x65\x6d\137\x75\163\145\x64\137\x70\x63\164" => $memTotal > 0 ? round(($memTotal - $memFree) / $memTotal * 100, 2) : 0, "\164\151\x6d\145\163\x74\x61\x6d\160" => time()]);

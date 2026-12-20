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
 declare (strict_types=1); goto eZzE2ZLJ; mYprpNJX: ignore_user_abort(false); goto crm6fmS7; v2BRtoFB: $player = new GDPlayer\Core\Player($isDownloadPage); goto nzo71VdJ; eZzE2ZLJ: session_write_close(); goto a2i5JKPx; N_AgrvPk: $headers[] = "\103\x6f\156\164\145\x6e\x74\55\124\171\160\x65\x3a\40\x74\145\x78\x74\x2f\160\154\141\151\x6e\73\x20\143\150\141\162\163\x65\x74\75\165\164\x66\55\x38"; goto OydwsP7x; crm6fmS7: $headers = []; goto N_AgrvPk; OydwsP7x: createResponseHeaders($headers); goto dlkdekZ6; nzo71VdJ: $player->setPlayerConfigPassword($_GET["\160"] ?? ''); goto Tn1r3fZb; dlkdekZ6: $isDownloadPage = validateBoolean($_GET["\x64\154"] ?? 0); goto v2BRtoFB; a2i5JKPx: set_time_limit(0); goto mYprpNJX; Tn1r3fZb: echo $isDownloadPage ? $player->getDownloadPageConfig() : $player->getEmbedPageConfig();

<?php /*
 * Project: GDPlayer
 * Version: 4.8.2
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * Copyright 2020 - 2026 https://github.com/gdplayerto
*/ declare (strict_types=1);
namespace GDPlayer\Core;
use GDPlayer\Config\App;
use GDPlayer\Config\Config;
final class Hosting  {
private Config $config;
private array $downloadUrls = [];
private array $fullPathId = ["cloudmailru", "facebook", "mediacm", "navertv", "rumble", "tiktok", "wetransfer"];
private array $fullPathQryId = ["googlephotos"];
private array $fullQryId = [];
private string $host = "direct";
private array $hostnameList = [];
private string $id = '';
private array $lastPathId = ["amazon", "archive", "dailymotion", "dropload", "dzen", "gofile", "lulustream", "mymailru", "pixeldrain", "sendvid", "streamable", "supervideo", "uqload", "vidmoly", "vimeo", "voe", "vtube", "vudeo", "yadisk", "yourupload", "vk", "savefiles", "streamhg", "embedtv", "embedtv2"];
private array $onePathId = ["vidara", "aparat", "cyberdrop", "dood", "filemail", "filemoon", "krakenfiles", "mediafire", "mixdrop", "okru", "streamtape", "turboviplay", "vidyard", "earnvids", "nossoplayer"];
private array $removeFromId = ["embed-", "-600x450", "file/", "/view", "video/embed/", ".html", ".htm"];
private string $url = '';
private array $zeroPathId = ["cyberfile", "fileupload", "fireload", "goodstream", "hexupload", "hxfile", "iceyfile", "mp4upload", "sibnet", "streama2z", "udrop", "vidoza", "vidtube", "thetube"];
public function __construct(string $url = '')  {
goto wR46SOoB;
wR46SOoB: \session_write_close();
goto NKn9q8w8;
wAyxiIOG: $customHostnames = [];
goto dxSS6FQ2;
bPiyn3WT: $defaultHostnamesJson = \customJsonDecode(\file_get_contents(App::JSON_PATH . "custom-hostnames.json") ?: "{}");
goto GPc0MMIT;
SRMAIUpB: $this->setURL($url);
goto lX1PonG7;
ss3BSGND: yhaC0pbU: goto vXkT3IPU;
U13NbHd3: $defaultUrls = \customJsonDecode(\file_get_contents(App::JSON_PATH . "download-urls.json") ?: "{}");
goto rRBS9o4A;
vXkT3IPU: \ksort($this->downloadUrls);
goto SRMAIUpB;
dxSS6FQ2: foreach ($defaultHostnamesJson as $k => $v)  {
goto NAqc8vCg;
zP8WecOV: goto HZyd3gC3;
goto tIku83U0;
QX4RNBno: $customHostnames[$k] = $dbHostnames[$k];
goto Knm35k1c;
jgOobYEM: G5I_dgDq: goto SbskJ1jX;
L6x2RB8R: $customHostnames[$k] = $v;
goto zP8WecOV;
NAqc8vCg: if (!empty($dbHostnames[$k]))  {
goto bDim4_Uc;
} goto L6x2RB8R;
tIku83U0: bDim4_Uc: goto QX4RNBno;
Knm35k1c: HZyd3gC3: goto jgOobYEM;
SbskJ1jX:
} goto YlqeHJcg;
V8T1wBND: foreach ($defaultUrls as $k => $v)  {
goto eDF5lg8X;
P4ec64Bn: SpQZnfJF: goto SF_VZS2r;
sGrgsA4t: goto sMV9h7la;
goto P4ec64Bn;
QjYQIjhg: sMV9h7la: goto v33LHPO1;
v33LHPO1: gWGo8QIU: goto fXHOXEEX;
SF_VZS2r: $this->downloadUrls[$k] = $dbUrls[$k];
goto QjYQIjhg;
LhDiW76g: $this->downloadUrls[$k] = $v;
goto sGrgsA4t;
eDF5lg8X: if (!empty($dbUrls[$k]))  {
goto SpQZnfJF;
} goto LhDiW76g;
fXHOXEEX:
} goto ss3BSGND;
K7m6DDxk: R3NbE1Gr: goto U13NbHd3;
rRBS9o4A: $dbUrls = \customJsonDecode($this->config->get("download-urls") ?? "{}");
goto V8T1wBND;
GPc0MMIT: $dbHostnames = \customJsonDecode($this->config->get("custom-hostnames") ?? "{}");
goto wAyxiIOG;
NKn9q8w8: $this->config = new Config();
goto bPiyn3WT;
caa1S1dB: foreach ($customHostnames as $k => $v)  {
$this->hostnameList[$k] = \is_string($v) ? \array_map("trim", \explode("
            ", $v)) : $v;
m0eRgXXY:
} goto K7m6DDxk;
YlqeHJcg: EndXfIHh: goto caa1S1dB;
lX1PonG7:
} public function __debugInfo(): array  {
return App::info();
} private function extractHost(): void  {
goto BrDVfsid;
WhLdC_W_: goto dMQ0H07P;
goto ftBnItCH;
BrDVfsid: $urlParser = \parse_url($this->url);
goto M_gEE5u6;
F92rkuDm: $searchHost3 = \array_values(\array_filter(\array_map(function ($v) use ($hostList)  {
goto M9zIm6cr; M9zIm6cr: if (!\in_array($v, $hostList, true))  {
goto Fb8912EC;
} goto PJp64k49; PJp64k49: $key = \array_search($v, $hostList, true); goto cDNGCvD6; cDNGCvD6: return $hostList[$key]; goto jxM9oTr7; jxM9oTr7: Fb8912EC: goto DWZeRp8U; DWZeRp8U:
}, $domainParts)));
goto EautwubO;
mYYCdioS: mY1_iyK4: goto BwQSwFqo;
wvxtTbIZ: OxanTbhk: goto kU6sz8jO;
rw44N9LN: $domain1 = \strtolower(\str_replace("www.", '', $domain));
goto SAC2MQVt;
WzueLJo3: goto dMQ0H07P;
goto Utaw93rL;
ln90sH4_: foreach ($this->hostnameList as $host => $domains)  {
goto Lk7srxXX;
KOJS1jrt: mN3J0MLg: goto waJc7GPA;
Lk7srxXX: foreach ($domains as $domain)  {
goto YvBJ5pLy;
QCv0i0i2: ywraQX7T: goto pZ8J5QYA;
YvBJ5pLy: if (empty($domain))  {
goto ywraQX7T;
} goto W5y8SfKX;
pZ8J5QYA: MjAf9EPk: goto EKGYQHqC;
W5y8SfKX: $replacement[\strtolower($domain)] = \strtolower($host) . ".";
goto QCv0i0i2;
EKGYQHqC:
} goto rxZ9lent;
rxZ9lent: naT18fKq: goto KOJS1jrt;
waJc7GPA:
} goto w5SA5WDk;
Hi0x5NhN: $replacement = [];
goto ln90sH4_;
SAC2MQVt: $searchHost1 = \array_search($domain1, $hostList, true);
goto dFpRS6Mb;
LnPwLIDZ: if ($searchHost2 !== false)  {
goto mY1_iyK4;
} goto BolsbSfu;
hbAKnfEN: $domainParts = \explode(".", $domain1);
goto F92rkuDm;
EautwubO: if ($searchHost1 !== false)  {
goto preLHCDc;
} goto LnPwLIDZ;
aof_OQrD: $domain = \strtr($urlParser["host"], $replacement);
goto rw44N9LN;
M_gEE5u6: if (!empty($urlParser["host"]))  {
goto OxanTbhk;
} goto c6jgRDNU;
bERslexW: $this->handleSpecialHostOverrides();
goto ujngzaHU;
c6jgRDNU: $this->host = "direct";
goto kY1xAU3Z;
WEFFYNhm: goto dMQ0H07P;
goto mYYCdioS;
j3hoO4nZ: $this->host = $hostList[$searchHost1];
goto WEFFYNhm;
w5SA5WDk: CKmU2nea: goto aof_OQrD;
yGfWj1WR: $this->host = $searchHost3[0];
goto yhleQMHq;
tZAqnyfV: $searchHost2 = \array_search($domain2, $hostList, true);
goto hbAKnfEN;
kY1xAU3Z: return;
goto wvxtTbIZ;
FbzIkSHC: $this->host = "direct";
goto WhLdC_W_;
BwQSwFqo: $this->host = $hostList[$searchHost2];
goto WzueLJo3;
ftBnItCH: preLHCDc: goto j3hoO4nZ;
kU6sz8jO: $hostList = \array_map(strtolower(...), \array_keys($this->hostnameList));
goto Hi0x5NhN;
dFpRS6Mb: $domain2 = \strtolower(\str_replace(".", '', $domain1));
goto tZAqnyfV;
yhleQMHq: dMQ0H07P: goto bERslexW;
Utaw93rL: IhAgqGpr: goto yGfWj1WR;
BolsbSfu: if (!empty($searchHost3[0]))  {
goto IhAgqGpr;
} goto FbzIkSHC;
ujngzaHU:
} private function extractID(): void  {
goto YB5PXQ4g;
T3AsBwGf: if (!\in_array($this->host, $this->onePathId, true))  {
goto VDiiy2_h;
} goto gjI4B75b;
Q9XntoxQ: return;
goto fhcEoSvh;
u5QzQcH2: if (!($this->host === "dailymotion" && !empty($qry["video"])))  {
goto UXXa3IYK;
} goto ALw__1eM;
GBgYHHxi: $this->id = $qry["videoid"];
goto eohpCUW8;
uV_jcbuj: return;
goto hjij5fof;
jgv51x6U: $this->id = $query;
goto re_PRoaQ;
QyqaiPwk: $qry = \array_filter($qry, fn($val, $key) => \is_string($key) && \is_string($val), \ARRAY_FILTER_USE_BOTH);
goto vH4Ai78A;
zxudzMF9: the0MkoG: goto YtEG5ZWN;
kwB35Y29: return;
goto indV9OEN;
B8BCQIrZ: return;
goto wJPvTq7N;
XlRsbB8N: if (!($this->host === "blogger" && !empty($qry["token"])))  {
goto the0MkoG;
} goto o12qDZ8j;
eohpCUW8: return;
goto pOfX1kuq;
HISgLKHW: if (!\in_array($this->host, $this->fullPathId, true))  {
goto EeTuiYqB;
} goto rATEwG__;
fiQmzp5B: trHx9VLv: goto lqNxpnC2;
oLxkOERk: gSX41ijI: goto CnKuiGA6;
pOfX1kuq: p42ph8G5: goto dKRBzfy_;
bsCKCOuX: return;
goto pwI2yYk2;
LwM4MInd: if (!\in_array($this->host, $this->zeroPathId, true))  {
goto JWvI1LDQ;
} goto eAFqDYMS;
joBFoTqc: \parse_str($query, $qry);
goto QyqaiPwk;
IL7FRPwu: return;
goto ur83I4T1;
B0ZY_i3n: $this->id = $qry["live"];
goto IL7FRPwu;
roPYVYuX: $path = $parsed["path"] ?? '';
goto Y0RPHIh3;
SlHbeuip: UXXa3IYK: goto PXOYuQCb;
eAFqDYMS: $this->id = $pathExplode[0];
goto JwjebBqi;
a7IYiiJn: $parsed = \parse_url($this->url);
goto roPYVYuX;
XOmWoX3b: if (empty($query))  {
goto nz2YCrmb;
} goto joBFoTqc;
ygZAb6sB: $this->id = $path;
goto B8BCQIrZ;
uNxo_WrM: $this->id = $this->url;
goto IXXKSMKW;
svorp2HC: return;
goto oLxkOERk;
yXvXlrGx: return;
goto fyxYGBTl;
hjij5fof: EeTuiYqB: goto rC6cZ0iq;
ur83I4T1: hG33rr1r: goto u5QzQcH2;
tqhX0r1O: Prg47tKb: goto RYT58cty;
wJPvTq7N: dpEGm3Ee: goto puWmcWzI;
urUlXATb: YkI7QWLF: goto LwM4MInd;
FHPzfE91: return;
goto fiQmzp5B;
JwjebBqi: return;
goto lbXsByx7;
KbGoYF2m: $this->id = $qry["z"];
goto svorp2HC;
ALw__1eM: $this->id = $qry["video"];
goto rsAXQLUR;
rATEwG__: $this->id = $path;
goto uV_jcbuj;
indV9OEN: PTbPZEM_: goto HISgLKHW;
lbXsByx7: JWvI1LDQ: goto T3AsBwGf;
YtEG5ZWN: if (!($this->host === "sibnet" && !empty($qry["videoid"])))  {
goto p42ph8G5;
} goto GBgYHHxi;
rC6cZ0iq: if (!(\in_array($this->host, $this->fullPathQryId, true) || \str_contains($this->url, "reviews/") && \str_contains($this->url, "item=")))  {
goto YkI7QWLF;
} goto CavXpedP;
TyiuW3m_: jeS2MMAA: goto uZ0x5chN;
lqNxpnC2: if (!($this->host === "dzen" && \str_contains($this->url, ".dzen.ru")))  {
goto xMJhGpSk;
} goto uNxo_WrM;
o12qDZ8j: $this->id = $qry["token"];
goto qSK0NWRh;
pwI2yYk2: ODxhXXIH: goto XlRsbB8N;
qSK0NWRh: return;
goto zxudzMF9;
sAqFRMMe: $this->id = $path;
goto kwB35Y29;
WFvIIOGb: if (!($this->host === "yadisk" && \str_contains($this->url, "d/")))  {
goto dpEGm3Ee;
} goto ygZAb6sB;
ezlxodeP: $this->id = $this->url;
goto yXvXlrGx;
gjI4B75b: $this->id = $pathExplode[1] ?? '';
goto Q9XntoxQ;
xjLtBlfZ: xMJhGpSk: goto a7IYiiJn;
PXOYuQCb: nz2YCrmb: goto WFvIIOGb;
fyxYGBTl: QvVlmS9r: goto VHYXol1s;
oYc4IERA: $this->id = $qry["id"] ?? $qry["v"] ?? '';
goto bsCKCOuX;
mO7qZ2hF: $this->id = \getDriveId($this->url);
goto FHPzfE91;
nrVyYYr0: return;
goto urUlXATb;
dKRBzfy_: if (!($this->host === "vk" && !empty($qry["z"])))  {
goto gSX41ijI;
} goto KbGoYF2m;
Y0RPHIh3: $query = $parsed["query"] ?? '';
goto hcq6J_Mt;
VHYXol1s: if (!($this->host === "gdrive"))  {
goto trHx9VLv;
} goto mO7qZ2hF;
Hd7Qp0Jv: $this->id = \end($pathExplode) ?: '';
goto j7tXgBsj;
eDGwTC4u: if (!\in_array($this->host, $this->fullQryId, true))  {
goto jeS2MMAA;
} goto jgv51x6U;
YB5PXQ4g: if (!($this->host === "direct"))  {
goto QvVlmS9r;
} goto ezlxodeP;
j7tXgBsj: return;
goto tqhX0r1O;
fhcEoSvh: VDiiy2_h: goto EaXY_3xj;
hcq6J_Mt: $pathExplode = \explode(App::SLASH, \trim($path, App::SLASH));
goto XOmWoX3b;
re_PRoaQ: return;
goto TyiuW3m_;
vH4Ai78A: $vQryHosts = ["brplayer", "ecast123", "youtube"];
goto eDGwTC4u;
rsAXQLUR: return;
goto SlHbeuip;
puWmcWzI: if (!($this->host === "mymailru" && \str_contains($this->url, "/mail/")))  {
goto PTbPZEM_;
} goto sAqFRMMe;
CavXpedP: $this->id = $path . (empty($query) ? '' : "?" . $query);
goto nrVyYYr0;
IXXKSMKW: return;
goto xjLtBlfZ;
CnKuiGA6: if (!($this->host === "gocast2" && !empty($qry["live"])))  {
goto hG33rr1r;
} goto B0ZY_i3n;
uZ0x5chN: if (!\in_array($this->host, $vQryHosts, true))  {
goto ODxhXXIH;
} goto oYc4IERA;
EaXY_3xj: if (!(\in_array($this->host, $this->lastPathId, true) || \str_contains($this->url, "youtu.be")))  {
goto Prg47tKb;
} goto Hd7Qp0Jv;
RYT58cty:
} private function getOnedriveDownloadUrl(): string  {
goto oMGVZSrE;
H0wHvIFQ: return $result;
goto cBKrXnus;
Lo3140VZ: if (\str_contains($this->id, "parId"))  {
goto Usv79NKQ;
} goto WE6y1ghH;
eVAkaUmQ: MGm3gZmB: goto H0wHvIFQ;
CTDgwi3b: if (!\validateUrl($this->id))  {
goto vr7Kcc4z;
} goto cRN3GaVC;
xLdTtpHG: goto MGm3gZmB;
goto XXi88iiw;
udb0nvlI: $result .= "?" . $this->id;
goto eVAkaUmQ;
XXi88iiw: Usv79NKQ: goto udb0nvlI;
WE6y1ghH: $result .= "embed?" . $this->id;
goto xLdTtpHG;
cRN3GaVC: return $this->id;
goto pht3fk8I;
pht3fk8I: vr7Kcc4z: goto Lo3140VZ;
oMGVZSrE: $result = "https://onedrive.live.com/";
goto CTDgwi3b;
cBKrXnus:
} private function getWetransferDownloadUrl(): string  {
goto C1wwQS91;
b4XaDxDf: $baseURL = "https://collect.wetransfer.com/";
goto SethLqdT;
L2jYHPy1: goto bL0Ieyfw;
goto fy0e0219;
pgfMgzqb: $baseURL = "https://portals.wetransfer.com/";
goto L2jYHPy1;
SethLqdT: goto bL0Ieyfw;
goto UrvHaz08;
C1wwQS91: $baseURL = "https://we.tl/";
goto iG_zoJwy;
iG_zoJwy: if (\str_contains($this->id, "reviews/"))  {
goto kch9SzWw;
} goto BGa1QavJ;
JYih1LDd: goto bL0Ieyfw;
goto ENVabYtJ;
BGa1QavJ: if (\str_contains($this->id, "board/"))  {
goto YlpB8gAI;
} goto R1xZrQYl;
UrvHaz08: GfnEpjbK: goto dRvOHDIS;
fy0e0219: YlpB8gAI: goto b4XaDxDf;
pfsabuAn: return $baseURL . $this->id;
goto m6c3yrci;
R1xZrQYl: if (\str_contains($this->id, "downloads/"))  {
goto GfnEpjbK;
} goto JYih1LDd;
ENVabYtJ: kch9SzWw: goto pgfMgzqb;
v79OpN_x: bL0Ieyfw: goto pfsabuAn;
dRvOHDIS: $baseURL = "https://wetransfer.com/";
goto v79OpN_x;
m6c3yrci:
} private function handleSpecialHostOverrides(): void  {
goto e1IS_pJV;
Yp5P7p0P: yHOWFXB2: goto LNBmf9dQ;
khyIkBwQ: if (!(!\str_contains($this->url, "vidmoly") && !\str_contains($this->url, "rumble") && !empty($peertubeSearch)))  {
goto AfCvm4t9;
} goto bWyfIoKV;
h05XhzRB: AfCvm4t9: goto TRx5j5SS;
SeSq6UOt: $this->host = "direct";
goto Yp5P7p0P;
xnJNECq1: HuIjxImG: goto Cz21CqfT;
TRx5j5SS: if (!(\str_contains($this->url, "rumble.cloud") || \str_contains($this->url, "cloud.mail.ru") && \str_contains($this->url, "weblink/view")))  {
goto yHOWFXB2;
} goto SeSq6UOt;
H30P2l8K: $this->host = "direct";
goto xnJNECq1;
LNBmf9dQ: if (!(\str_contains($this->url, "archive.org") && \str_contains($this->url, "/download/")))  {
goto HuIjxImG;
} goto H30P2l8K;
bWyfIoKV: $this->host = "peertube";
goto h05XhzRB;
e1IS_pJV: $peertubeSearch = \array_filter(["/w/", "/videos/watch/", "/videos/embed/"], fn($dt) => \str_contains($this->url, $dt));
goto khyIkBwQ;
Cz21CqfT:
} public function getDownloadLink(): string  {
goto sABuy28V;
j7h0eS0W: $result = \sprintf($this->downloadUrls[$this->host], \ltrim($this->id, "/"));
goto zT5F5ol_;
zT5F5ol_: tTMipUSP: goto UyNjWFPQ;
UyNjWFPQ: return \sanitizeUrl(\trim($result));
goto MuVwN7nR;
YylnpO9A: if (!(!\validateUrl($result) && isset($this->downloadUrls[$this->host])))  {
goto tTMipUSP;
} goto j7h0eS0W;
TXDBgqPL: $result = match (true)  {
$this->host === "blogger" && !\validateUrl($this->id) => $urls["blogger"] . $this->id, $this->host === "googlephotos" && !\str_contains($this->id, "key=") => $urls["gp"] . \ltrim($this->id, "/"), $this->host === "mymailru" && !\is_numeric($this->id) => $urls["mailru"] . $this->id, $this->host === "onedrive" => $this->getOnedriveDownloadUrl(), $this->host === "sibnet" && \is_numeric($this->id) => $urls["sibnet"] . $this->id, $this->host === "wetransfer" => $this->getWetransferDownloadUrl(), $this->host === "yadisk" && \str_contains($this->id, "d/") => $urls["yadisk"] . $this->id, default => $this->id,
};
goto YylnpO9A;
sABuy28V: $urls = ["blogger" => "https://www.blogger.com/video.g?token=", "gp" => "https://photos.app.goo.gl/", "mailru" => "https://my.mail.ru/", "sibnet" => "https://video.sibnet.ru/shell.php?videoid=", "yadisk" => "https://disk.yandex.com/"];
goto TXDBgqPL;
MuVwN7nR:
} public function getHost(): string  {
return \trim($this->host);
} public function getID(): string  {
goto MDDSswxw;
KakzPpZU: return \str_replace($this->removeFromId, '', $this->id);
goto tXxkxo58;
MDDSswxw: if (!($this->host === "direct"))  {
goto sA2pSfRI;
} goto sJHtNBBz;
sJHtNBBz: return \sanitizeUrl(\trim($this->id, " \/?&#
        	 "));
goto gIHMx34b;
gIHMx34b: sA2pSfRI: goto KakzPpZU;
tXxkxo58:
} public function setHost(string $host = ''): self  {
$this->host = \strtolower(\trim($host));
return $this;
} public function setID(string $id = ''): self  {
$this->id = \trim($id);
return $this;
} public function setURL(string $url = ''): self  {
goto gOI21QUJ;
TrQa3WzS: return $this;
goto i6k3zhcC;
CwVgA1ug: $this->extractHost();
goto Zh1dOq5W;
Zh1dOq5W: $this->extractID();
goto TrQa3WzS;
gOI21QUJ: $this->url = \trim($url);
goto WNpwVSEQ;
ZxkDuEP9: $this->host = "direct";
goto CwVgA1ug;
WNpwVSEQ: $this->id = $this->url;
goto ZxkDuEP9;
i6k3zhcC:
}
}

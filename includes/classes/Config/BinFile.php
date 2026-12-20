<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Config;
use GDPlayer\Service\InstanceCache;
final class BinFile {
    private Config $config;
    public function __construct() {
        \session_write_close();
        $this->config = new Config();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    public function getBypassedHosts(bool $default = false): array {
        if (!$default) {
            return \array_values(\array_filter(\array_replace($this->getContent('bypassed-hosts.json'), \customJsonDecode($this->config->get('bypass_host') ?? '[]'))));
        }
        return $this->getContent('bypassed-hosts.json');
    }
    public function getCloudflareHosts(): array {
        return $this->getContent('cloudflare-hosts.json');
    }
    public function getContent(string $filename, string $cacheKey = '', bool $withoutCache = false): array {
        if ($filename === 'timezone.json') {
            $filename = 'timezones.json';
        } elseif($filename === 'countries_by_continent.json') {
            $filename = 'countries-by-continent.json';
        } elseif(false) {
            $filename = 'hls-mp4-hosts.json';
        }
        $file = App::JSON_PATH . $filename;
        if ($withoutCache) {
            return \customJsonDecode(\getFileContent($file) ?: '[]');
        }
        $cacheKey = !empty($cacheKey) ? $cacheKey : \pathinfo($filename, \PATHINFO_FILENAME);
        $cache = InstanceCache::getItem($cacheKey);
        if ($cache?->isHit()) {
            return $cache->get();
        }
        $data = \customJsonDecode(\getFileContent($file) ?: '[]');
        $cache?->set($data)->addTag(App::OPTIONS_TAG)->expiresAfter(86400);
        InstanceCache::save($cache);
        return $data;
    }
    public function getContinentList(): array {
        return $this->getContent('continents.json', 'continet-list');
    }
    public function getCountries(): array {
        return $this->getContent('countries.json');
    }
    public function getCustomExtensions(): array {
        return $this->getContent('custom-extensions.json');
    }
    public function getCustomHeaders(): array {
        return \customJsonDecode($this->config->get('custom_headers') ?? $this->getContent('custom-headers'));
    }
    public function getCustomHostnames(bool $withoutCache = false): array {
        return $this->getContent('custom-hostnames.json', 'custom-hostnames', $withoutCache);
    }
    public function getDownloadUrls(): array {
        $downloadUrls = \array_replace($this->getContent('download-urls.json'), \customJsonDecode($this->config->get('download-urls') ?? '{}'));
        \ksort($downloadUrls);
        return $downloadUrls;
    }
    public function getExampleLinks(): array {
        return $this->getContent('supported-hosts.json');
    }
    public function getHLSMP4Hosts(): array {
        return $this->getContent('hlsmp4-hosts.json');
    }
    public function getHighAscii(): array {
        return $this->getContent('high-ascii.json');
    }
    public function getHostList(): array {
        return $this->getContent('host-list.json');
    }
    public function getLanguageList(): array {
        return $this->getContent('languages.json');
    }
    public function getMagicFile(): array {
        return $this->getContent('magic-file.json');
    }
    public function getShortenerList(): array {
        return $this->getContent('shortener-list.json');
    }
    public function getTimeoutHosts(): array {
        return $this->getContent('timeout-hosts.json');
    }
    public function getTimezoneList(): array {
        return $this->getContent('timezone.json', 'timezone-list');
    }
}

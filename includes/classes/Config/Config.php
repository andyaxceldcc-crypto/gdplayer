<?php
/* Deobfuscated with Pyxsoft Anti Malware - https://www.pyxsoft.com */

declare(strict_types = 1) ;
namespace GDPlayer\Config;
use GDPlayer\Model\Setting;
use GDPlayer\Service\InstanceCache;
final class Config {
    private Setting $setting;
    public function __construct() {
        \session_write_close();
        $this->setting = new Setting();
    }
    public function __debugInfo(): array {
        return App::info();
    }
    private static function createNewUri(): string {
        return \strtok($_SERVER['REQUEST_URI'], '?') . '?clearCache=1';
    }
    private static function parseRows(array $list = array()): array {
        $result = array();
        foreach($list as $row) {
            $result[$row['key']] = self::parseValue($row['value']);
        }
        return $result;
    }
    private static function parseValue(mixed $value): mixed {
        $search = array('true', 'false');
        if (!\in_array($value, $search, true)) {
            return $value;
        }
        return (bool)\str_replace($search, array('1', '0'), $value);
    }
    public function clearCache(): bool {
        return InstanceCache::deleteItemsByTags(array(App::PLAYER_CONFIG_TAG, App::OPTIONS_TAG, 'db-hasData_tb_settings', 'db-rawFetch_tb_settings', 'db-rawFetchAll_tb_settings', 'db-get_tb_settings', 'db-getOne_tb_settings', 'db-getTotalRows_tb_settings', 'db-getNumRows_tb_settings'));
    }
    public function get(?string $key): mixed {
        $data = $this->setting->setCriteria('key', $key)->getOne(array('value'));
        if (!isset($data['value'])) {
            return null;
        }
        return self::parseValue($data['value']);
    }
    public function getAll(): array {
        return self::parseRows($this->setting->get(array('key', 'value')));
    }
    public function getMulti(array $keys = array()): array {
        if (empty($keys)) {
            return array();
        }
        $result = self::parseRows($this->setting->getWhereIn('key', $keys, array('key', 'value')));
        foreach($keys as $key) {
            if (!isset($result[$key])) {
                $result[$key] = null;
            }
        }
        return $result;
    }
    public function reset(string $title): void {
        $deleted = $this->setting->setCriteria('key', '', '<>')->delete();
        if ($deleted) {
            $this->clearCache();
            \createAlert('success', "The {$title} has been successfully reset", self::createNewUri());
        } else {
            \createAlert('error', "The {$title} failed to reset", $_SERVER['REQUEST_URI']);
        }
    }
    public function save(string $key, mixed $value): mixed {
        if ($this->setting->setCriteria('key', $key)->hasData()) {
            $result = $this->setting->setCriteria('key', $key)->update(array('value' => $value));
        } else {
            $result = $this->setting->insert(array('key' => $key, 'value' => $value));
        }
        return $result;
    }
    public function saveAll(array $data, string $title = 'Settings'): void {
        if (!\isAdmin()) {
            \createAlert('error', 'Unauthorize', $_SERVER['REQUEST_URI']);
        }
        foreach($data as $k => $v) {
            $v = $k === 'main_site' ? \rtrim($v, App::SLASH) . App::SLASH : $v;
            $this->save($k, $v);
        }
        \createAlert('success', "The {$title} have been successfully updated", self::createNewUri());
    }
}

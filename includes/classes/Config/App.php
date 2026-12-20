<?php
declare(strict_types=1);

namespace GDPlayer\Config;

enum App
{
    public const ACCEPT_LANGUAGE = "en;q=0.9";
    public const APP_VERSION = "4.8.3";
    public const BACKEND_BASEURL = BASE_URL . ADMIN_DIR . self::SLASH;
    public const BACKEND_PATH = self::VIEWS_PATH . self::BACKEND_SLASH;
    public const BACKEND_SLASH = "backend/";
    public const BACKEND_THEME_PATH = self::THEMES_PATH . self::BACKEND_SLASH . BACKEND_THEME . self::SLASH;
    public const BIN_PATH = self::INCLUDES_PATH . "bin/";
    public const CACHE_PATH = BASE_DIR . "cache/";
    public const CSS_PLAYER_VERSION = "3.3.8";
    public const DATA_PATH = BASE_DIR . "resources/data/";
    public const DB_VERSION = 101;
    public const FRONTEND_PATH = self::VIEWS_PATH . self::FRONTEND_SLASH;
    public const FRONTEND_SLASH = "frontend/";
    public const FRONTEND_THEME_BASEURL = self::THEMES_BASEURL . self::FRONTEND_SLASH . FRONTEND_THEME . self::SLASH;
    public const FRONTEND_THEME_PATH = self::THEMES_PATH . self::FRONTEND_SLASH . FRONTEND_THEME . self::SLASH;
    public const GEOIP_PATH = self::DATA_PATH . "geoip/";
    public const GIGABYTES = 1073741824;
    public const IMAGES_BASEURL = self::UPLOADS_BASEURL . "images/";
    public const IMAGES_PATH = self::UPLOADS_PATH . "images/";
    public const INCLUDES_PATH = BASE_DIR . "includes/";
    public const JSON_PATH = self::DATA_PATH . "json/";
    public const JS_DOWNLOAD_VERSION = "3.3.8";
    public const JS_PLAYER_VERSION = "4.6.6";
    public const JS_VERSION = "3.9.8";
    public const KILOBYTES = 1024;
    public const LOG_PATH = self::TMP_PATH . "logs/";
    public const MAXMIND_COUNTRY_FILE = self::GEOIP_PATH . "GeoLite2-Country.mmdb";
    public const MAXMIND_FILE = self::GEOIP_PATH . "GeoLite2-ASN.mmdb";
    public const MAXMIND_PATH = self::GEOIP_PATH;
    public const MEGABYTES = 1048576;
    public const OLD_CHIPER = "aes-128-cbc";
    public const OPTIONS_TAG = "options";
    public const PLAYER_CONFIG_TAG = "player-config";
    public const PLUGINS_PATH = BASE_DIR . "plugins/";
    public const PUBLIC_PATH = BASE_DIR . "public/";
    public const SLASH = "/";
    public const SUBTITLES_BASEURL = self::UPLOADS_BASEURL . "subtitles/";
    public const SUBTITLES_PATH = self::UPLOADS_PATH . "subtitles/";
    public const TEMPLATES_PATH = self::INCLUDES_PATH . "templates/";
    public const THEMES_BASEURL = BASE_URL . "themes/";
    public const THEMES_PATH = BASE_DIR . "themes/";
    public const TMP_PATH = BASE_DIR . "tmp/";
    public const UPLOADS_BASEURL = BASE_URL . "uploads/";
    public const UPLOADS_PATH = self::PUBLIC_PATH . "uploads/";
    public const VIEWS_PATH = self::INCLUDES_PATH . "views/";

    public static function info(): array
    {
        return [
            "Author" => [
                [
                    "name" => "GDPlayer Developer",
                    "homepage" => "https://github.com/gdplayerto",
                    "email" => "adrian0308@protonmail.com",
                    "role" => "Developer",
                ],
            ],
            "support" => [
                "email" => "adrian0308@protonmail.com",
                "telegram" => "https://t.me/gdplayerto",
            ],
            "funding" => [
                [
                    "type" => "ko-fi",
                    "url" => "https://ko-fi.com/gdplayerdev",
                ],
            ],
            "Homepage " => "https://gdplayer.to",
            "App. Name" => "GDPlayer",
            "App. Version" => self::APP_VERSION,
            "Database Version" => self::DB_VERSION,
        ];
    }
}

<?php

/**
 * File: config-sample.php
 * Project: GDPlayer
 * File Created: Saturday, 4th July 2026 12:01:28 pm
 * Author: GDPlayer Developer (https://t.me/gdplayerto)
 * -----
 * Last Modified: Saturday, 4th July 2026 12:59:19 pm
 * Modified By: GDPlayer Developer (https://t.me/gdplayerto>)
 * -----
 * Copyright 2020 - 2026 https://github.com/gdplayerto
 */

declare(strict_types=1);

/** @define string BASE_URL Insert your website homepage url. Example: https://yoursite.com/ (slash at the end) */
define('BASE_URL', 'http://gdplayer-beta.test/');

/**
 * Insert random alphanumeric as security code to encrypt/decrypt the existing string on your site
 * @define string SECURE_SALT
 */
define('SECURE_SALT', 'xJh29ikas-!');

/**
 * Insert additional network interface hostnames or IP addresses installed on your server.
 * You can insert IPv6 here, but not all video hosting can be accessed with IPv6.
 * Example: ['eth0', '0.0.0.0', 'ffff:ffff:ffff::ffff']
 * @define string[] EXTRA_IP
 */
define('EXTRA_IP', []);

/** @define string ADMIN_DIR Backend url path. Default: administrator */
define('ADMIN_DIR', 'administrator');

/**  @define string BACKEND_THEME Backend theme folder name. Default: default */
define('BACKEND_THEME', 'default');

/** @define string FRONTEND_THEME Frontend theme folder name. Default: default */
define('FRONTEND_THEME', 'default');

/** @define string BASE_DIR The absolute path directory where this tool installed */
define('BASE_DIR', dirname(__FILE__, 2) . '/');

/** @define string USER_AGENT User agent makes this tool appear accessible to humans, not robots */
define(
    'USER_AGENT',
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:148.0) Gecko/20100101 Firefox/148.0'
);

/**
 * Network/file buffer size (mp4) for data transfer over the network and for file read-write
 * @define int BUFFER_SIZE
 */
define('BUFFER_SIZE', 1_024_000);

/**
 * Small buffer/chunk size (hls/mpd) for data transfer over the network and for file read-write
 * @define int SMALL_BUFFER_SIZE
 */
define('SMALL_BUFFER_SIZE', 512_000);

/**
 * Video Restreaming max. download speed in bytes (CURLOPT_MAX_RECV_SPEED_LARGE). Default: 0 means unlimited
 * @define int MAX_DOWNLOAD_SPEED
 */
define('MAX_DOWNLOAD_SPEED', 0);

/** @define string DB_DRIVER Database PDO driver name. Possible value: mysql, pgsql */
define('DB_DRIVER', 'mysql');

/** @define array<string,string|int> DB_MASTER */
define('DB_MASTER', [
    'host' => '127.0.0.1',
    'port' => 3_306,
    'database' => 'db_gdplayer_old',
    'username' => 'root',
    'password' => ''
]);

/** @define array<string,string|int> DB_REPLICA */
define('DB_REPLICA', DB_MASTER);

/** @define bool DB_ATTR_PERSISTENT */
define('DB_ATTR_PERSISTENT', false);

/**
 * Setting the prefetch size allows you to balance speed against memory usage for your application.
 * A larger prefetch size results in increased performance at the cost of higher memory usage.
 * Default: 1
 * @define int DB_ATTR_PREFETCH
 */
define('DB_ATTR_PREFETCH', 1);

/**
 * Sets the timeout value in seconds for communications with the database. Default: 0 means unlimited
 * @define int DB_ATTR_TIMEOUT
 */
define('DB_ATTR_TIMEOUT', 0);

/** @define int DB_CACHE_TIMEOUT Sets the database cache expires timeout value in seconds. Default: 15 */
define('DB_CACHE_TIMEOUT', 15);

/**
 * Specifies the cache driver that will be used to store the cache.
 * Available value: 'Apcu/Files/Memcache/Memcached/Predis/Redis/Sqlite'.
 * All cache drivers need to have PHP Extensions installed except 'Files' driver
 * @define string CACHE_DRIVER
 */
define('CACHE_DRIVER', 'Redis');

/** @define int CACHE_TIMEOUT This setting is a global cache expires timeout value in seconds. Default: 3600 */
define('CACHE_TIMEOUT', 10_800);

/** @define array<string,string|int> REDIS_CONFIG */
define('REDIS_CONFIG', [
    'host' => '127.0.0.1',
    'port' => 6_379,
    'database' => 0,
    'password' => '',
    'timeout' => 0
]);

/**
 * @define array<string,string|int> MEMCACHED_CONFIG PHP memcache(d) extension required
 */
define('MEMCACHED_CONFIG', [
    'host' => '127.0.0.1',
    'port' => 11_211,
    'saslUser' => '',
    'saslPassword' => ''
]);

/** @define bool DB_DEBUG */
define('DB_DEBUG', false);

/**
 * DNS servers for cURL async name resolutions.
 * List IP addresses separated by comma.
 * @define string[] DNS_SERVERS
 */
define('DNS_SERVERS', [
    '8.8.8.8,1.1.1.1,77.88.8.8',
    '8.8.4.4,1.0.0.1,77.88.8.1,180.76.76.76',
    '2001:4860:4860::8888,2001:4860:4860::8844',
    '2606:4700:4700::1111,2606:4700:4700::1001',
    '2a02:6b8::feed:0ff,2a02:6b8:0:1::feed:0ff,2400:da00::6666'
]);

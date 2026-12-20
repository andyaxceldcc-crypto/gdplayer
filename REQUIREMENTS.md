# System Requirements

## Operating System

1. Linux / MacOS / Windows

## Web Server

2. Apache 2.4+ / LiteSpeed 1.5+ / Nginx 1.10+

## Environment Runtime

3. PHP 8.1+

## Database Engine

4. MySQL 5.7.9+ / MariaDB 10.0.10+

## Caching Memory

5. Redis 3.2+ / Memcached 16+

## PHP Extensions:

1. ionCube Loader (Required for Commercial/Proprietary Version validation)
2. ctype
3. curl
4. filter
5. hash
6. intl
7. json
8. mbstring
9. openssl
10. pdo_mysql
11. fileinfo
12. bz2
13. zend-opcache
14. redis (optional)
15. memcache(d) (optional)
16. zstd (optional)
17. igbinary (optional)

## Required PHP Functions & Security Policy:

The following system functions must be enabled in your `php.ini` configuration for features like plugin process execution, environment variable handling, and license checking:

1. shell_exec
2. proc_open
3. proc_close
4. proc_get_status
5. popen
6. putenv
7. sockets

⚠️ **SECURITY WARNING FOR SYSTEM ADMINISTRATORS:** Because functions like `shell_exec` and `proc_open` interact directly with the underlying operating system, it is heavily advised to run this application within a isolated container (e.g., Docker) or secure chroot jail. Ensure your web server user execution privileges are strictly locked down to mitigate Remote Code Execution (RCE) vectors.

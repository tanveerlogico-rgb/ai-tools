<?php
/**
 * System Information Tool
 */
return [
    "php_version" => PHP_VERSION,
    "server_time" => date('Y-m-d H:i:s'),
    "memory_usage" => memory_get_usage(),
    "os" => PHP_OS
];

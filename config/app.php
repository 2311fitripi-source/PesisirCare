<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$baseUrl = strpos($scriptName, '/PesisirCare/') === 0 ? '/PesisirCare' : '';
define('BASE_URL', $baseUrl);

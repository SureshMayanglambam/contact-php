<?php

// Load credentials from .env at project root
$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    http_response_code(500);
    exit('Configuration error: .env file not found. Copy .env.example to .env and fill in credentials.');
}

$env = parse_ini_file($envPath);
if ($env === false) {
    http_response_code(500);
    exit('Configuration error: .env file is not readable.');
}

// SMTP Settings
define('SMTP_HOST', $env['SMTP_HOST']);
define('SMTP_USER', $env['SMTP_USER']);
define('SMTP_PASS', $env['SMTP_PASS']);
define('SMTP_PORT', (int) $env['SMTP_PORT']);

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

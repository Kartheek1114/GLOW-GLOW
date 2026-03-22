<?php
/**
 * Global Bootstrap File
 * Handles environment loading and session management
 */

if (!function_exists('loadEnv')) {
    function loadEnv($path) {
        if (!file_exists($path)) return;
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (!$line || strpos($line, '#') === 0) continue;
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $name = trim($parts[0]);
                $value = trim($parts[1]);
                if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                    putenv(sprintf('%s=%s', $name, $value));
                    $_ENV[$name] = $value;
                    $_SERVER[$name] = $value;
                }
            }
        }
    }
}

// Load .env from project root
loadEnv(dirname(__DIR__) . '/.env');

// Session management
if (session_status() === PHP_SESSION_NONE) {
    $tmp_dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tmp';
    if (!file_exists($tmp_dir)) {
        @mkdir($tmp_dir, 0777, true);
    }
    if (is_writable($tmp_dir)) {
        session_save_path($tmp_dir);
    }
    session_start();
}
?>

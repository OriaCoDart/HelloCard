<?php

/**
 * @file env.php
 * @brief Load environment variables from .env file
 * @author HelloCard Team
 */

/**
 * Load environment variables from .env file
 * @return void
 */
function loadEnv(): void
{
    $envFile = __DIR__ . '/.env';

    if (!file_exists($envFile)) {
        throw new Exception('.env file not found');
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Remove quotes if present
            $value = trim($value, '"\'');

            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Auto-load when file is included
loadEnv();

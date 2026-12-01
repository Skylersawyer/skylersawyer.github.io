<?php
/**
 * Configuration for the Unofficial ACAG Application Status Checker.
 *
 * You can set ACAG_ACCESS_TOKEN as an environment variable (e.g., in GitHub
 * Codespaces Secrets, Docker, or your PHP hosting provider) or in a local .env
 * file (never commit .env to GitHub). If left empty, users can paste the
 * Bearer access token directly in the web form.
 */

define('ACAG_API_URL', 'https://acagapi.punjab.gov.pk/api/Construction/GetCitizenApplicationStatus');

/**
 * Load key=value pairs from a local .env file if it exists.
 */
function load_local_env(string $envPath): void
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $pos = strpos($trimmed, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $pos));
        $val = trim(substr($trimmed, $pos + 1));
        $val = trim($val, "\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

load_local_env(__DIR__ . '/.env');

/**
 * Return the server-configured Bearer access token, if any.
 */
function get_configured_token(): string
{
    $token = getenv('ACAG_ACCESS_TOKEN');
    if ($token === false || trim($token) === '') {
        return '';
    }
    return preg_replace('/^Bearer\s+/i', '', trim($token)) ?? '';
}

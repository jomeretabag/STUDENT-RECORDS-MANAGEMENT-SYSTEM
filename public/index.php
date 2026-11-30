<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $publicDirectory = realpath(__DIR__);
    $requestedFile = realpath(
        $publicDirectory . DIRECTORY_SEPARATOR
        . ltrim(str_replace('/', DIRECTORY_SEPARATOR, rawurldecode($requestedPath)), DIRECTORY_SEPARATOR)
    );

    if (
        $requestedFile !== false
        && str_starts_with($requestedFile, $publicDirectory . DIRECTORY_SEPARATOR)
        && is_file($requestedFile)
    ) {
        return false;
    }
}

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

function url(string $path = ''): string
{
    $scriptName = rawurldecode(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = basename($scriptName) === 'index.php'
        ? rtrim(str_replace('\\', '/', dirname($scriptName)), '/')
        : '';
    if ($basePath !== '') {
        $basePath = '/' . implode('/', array_map('rawurlencode', explode('/', trim($basePath, '/'))));
    }

    return $basePath . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

function studentFullName(array $student): string
{
    $parts = [];
    foreach (['first_name', 'middle_name', 'last_name', 'suffix'] as $field) {
        $part = trim((string) ($student[$field] ?? ''));
        if ($part !== '') {
            $parts[] = $part;
        }
    }

    return implode(' ', $parts);
}

function studentInitials(array $student): string
{
    $initials = '';
    foreach (['first_name', 'last_name'] as $field) {
        $name = trim((string) ($student[$field] ?? ''));
        if (preg_match('/^./us', $name, $match) === 1) {
            $initials .= $match[0];
        }
    }

    return function_exists('mb_strtoupper')
        ? mb_strtoupper($initials, 'UTF-8')
        : strtoupper($initials);
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

set_exception_handler(static function (Throwable $exception): void {
    error_log(sprintf(
        '[Student Records] %s: %s in %s:%d',
        get_class($exception),
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    $isDatabaseError = $exception instanceof PDOException;
    http_response_code($isDatabaseError ? 503 : 500);
    $title = $isDatabaseError ? 'Database unavailable' : 'Application error';
    $message = $isDatabaseError
        ? 'The application could not reach the database. Check that MySQL is running and the database settings are correct.'
        : 'Something went wrong while processing this request. Please try again.';
    require APP_PATH . '/views/errors/application.php';
});

$scriptDirectory = rawurldecode(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')));
$cookieSegments = array_values(array_filter(explode('/', trim($scriptDirectory, '/')), 'strlen'));
$cookiePath = $cookieSegments === []
    ? '/'
    : '/' . implode('/', array_map('rawurlencode', $cookieSegments)) . '/';

session_name('student_records_session');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => $cookiePath,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (!session_start()) {
    throw new RuntimeException('Unable to start the application session.');
}

require_once APP_PATH . '/core/Autoload.php';
Autoload::register();

(new App())->run();

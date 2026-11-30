<?php
declare(strict_types=1);

final class Config
{
    public static function databaseHost(): string
    {
        return self::environment('STUDENT_DB_HOST', '127.0.0.1');
    }

    public static function databaseName(): string
    {
        return self::environment('STUDENT_DB_NAME', 'student_db');
    }

    public static function databasePort(): int
    {
        $port = self::environment('STUDENT_DB_PORT', '3307');
        if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
            throw new InvalidArgumentException('STUDENT_DB_PORT must be a valid TCP port.');
        }

        return (int) $port;
    }

    public static function databaseUser(): string
    {
        return self::environment('STUDENT_DB_USER', 'root');
    }

    public static function databasePassword(): string
    {
        return self::environment('STUDENT_DB_PASSWORD', '');
    }

    public static function databaseCharset(): string
    {
        return 'utf8mb4';
    }

    private static function environment(string $key, string $default): string
    {
        $value = getenv($key);

        return $value === false ? $default : $value;
    }
}

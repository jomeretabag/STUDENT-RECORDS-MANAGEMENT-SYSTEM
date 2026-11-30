<?php
declare(strict_types=1);

final class Autoload
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $locations = [
                APP_PATH . '/core/' . $class . '.php',
                APP_PATH . '/controllers/' . $class . '.php',
                APP_PATH . '/models/' . $class . '.php',
                ROOT_PATH . '/config/' . $class . '.php',
            ];

            foreach ($locations as $file) {
                if (is_file($file)) {
                    require_once $file;
                    return;
                }
            }
        });
    }
}

<?php
declare(strict_types=1);

final class App
{
    public function run(): void
    {
        $scriptName = rawurldecode(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
        $basePath = basename($scriptName) === 'index.php'
            ? rtrim(str_replace('\\', '/', dirname($scriptName)), '/')
            : '';
        $requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        if ($basePath !== '' && $requestPath === $basePath) {
            $requestPath = '/';
        } elseif ($basePath !== '' && str_starts_with($requestPath, $basePath . '/')) {
            $requestPath = substr($requestPath, strlen($basePath));
        }

        $segments = array_values(array_filter(
            explode('/', trim($requestPath, '/')),
            static fn (string $segment): bool => $segment !== ''
        ));

        $controllerName = 'Home';
        $action = 'index';
        $id = null;

        if ($segments === [] || $segments === ['home'] || $segments === ['dashboard']) {
            // The dashboard is the default route.
        } elseif ($segments === ['about']) {
            $action = 'about';
        } elseif (($segments[0] ?? '') === 'students') {
            $controllerName = 'Students';
            $route = array_slice($segments, 1);

            if ($route === []) {
                $action = 'index';
            } elseif ($route === ['create']) {
                $action = 'create';
            } elseif (isset($route[0]) && ctype_digit($route[0]) && (int) $route[0] > 0) {
                $id = (int) $route[0];
                $action = match ($route[1] ?? '') {
                    '' => 'show',
                    'edit' => 'edit',
                    'update' => 'update',
                    'delete' => 'delete',
                    default => '',
                };
                if (count($route) > 2) {
                    $action = '';
                }
            } else {
                $action = '';
            }
        } else {
            $action = '';
        }

        if ($action === '') {
            $this->notFound();
            return;
        }

        $controller = new $controllerName();
        if (!is_callable([$controller, $action])) {
            $this->notFound();
            return;
        }

        if ($id === null) {
            $controller->{$action}();
            return;
        }

        $controller->{$action}($id);
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo 'Page not found.';
    }
}

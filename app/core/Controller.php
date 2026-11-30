<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $view);
        }

        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        $data['csrfToken'] = $_SESSION['_csrf_token'];
        $data['flash'] = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        extract($data, EXTR_SKIP);

        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/layouts/sidebar.php';
        require $viewFile;
        require APP_PATH . '/views/layouts/footer.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['_flash'] = [
            'type' => in_array($type, ['success', 'warning', 'danger'], true) ? $type : 'success',
            'message' => $message,
        ];
    }

    protected function csrfIsValid(): bool
    {
        $submitted = $_POST['_csrf_token'] ?? null;
        $stored = $_SESSION['_csrf_token'] ?? null;

        return is_string($submitted)
            && is_string($stored)
            && $stored !== ''
            && hash_equals($stored, $submitted);
    }

    protected function csrfFailure(string $activeNav): void
    {
        http_response_code(419);
        $this->view('errors/csrf', [
            'title' => 'Form expired',
            'activeNav' => $activeNav,
        ]);
    }

    protected function requireMethod(string $method): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === $method) {
            return true;
        }

        http_response_code(405);
        header('Allow: ' . $method);
        echo 'Method not allowed.';
        return false;
    }
}

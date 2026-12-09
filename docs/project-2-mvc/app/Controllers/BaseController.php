<?php
/**
 * File 14 — app/Controllers/BaseController.php
 * Kelas dasar Controller: menyediakan render() untuk memuat View secara aman.
 */

declare(strict_types=1);

abstract class BaseController
{
    protected string $viewPath;

    public function __construct(?string $viewPath = null)
    {
        $this->viewPath = $viewPath ?? dirname(__DIR__) . '/Views';
    }

    protected function render(string $view, array $data = []): void
    {
        // Cegah path traversal: hanya huruf, angka, garis bawah, dan "/".
        if (!preg_match('#^[A-Za-z0-9_/]+$#', $view) || str_contains($view, '..')) {
            throw new InvalidArgumentException('Nama view tidak valid.');
        }
        $file = $this->viewPath . '/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(404);
            throw new RuntimeException("View '$view' tidak ditemukan.");
        }

        // Helper escape untuk View.
        $e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function redirect(string $action): void
    {
        header('Location: ?action=' . urlencode($action));
        exit;
    }
}

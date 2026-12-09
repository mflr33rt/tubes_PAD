<?php
/**
 * File 16 — app/Controllers/BaseController.php
 * Kelas dasar Controller: render() aman (anti path traversal), helper format untuk View,
 * flash message, redirect (pola Post/Redirect/Get), cek CSRF, dan cek hak akses.
 */

declare(strict_types=1);

abstract class BaseController
{
    protected string $viewPath;

    public function __construct(protected AuthService $auth, protected ?User $user = null, ?string $viewPath = null)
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

        // Helper untuk View: escape & format angka (View tidak menghitung apa pun).
        $e   = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $kg  = static fn($n): string => number_format((float) $n, 1, ',', '.') . ' kg';
        $rp  = static fn($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $pct = static fn($n, int $d = 1): string => number_format((float) $n, $d, ',', '.') . '%';
        $can = fn(string $perm): bool => $this->auth->authorize($this->user, $perm);

        $currentUser = $this->user?->toArray();
        $csrf        = $this->auth->csrfToken();
        $flash       = $this->pullFlash();

        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function redirect(string $action, array $params = []): never
    {
        header('Location: ?' . http_build_query(['action' => $action] + $params));
        exit;
    }

    protected function flash(bool $ok, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $ok ? 'ok' : 'bad', 'message' => $message];
    }

    private function pullFlash(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    /** Hanya izinkan POST dengan token CSRF yang sah. */
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            throw new RuntimeException('Metode tidak diizinkan.');
        }
        if (!$this->auth->verifyCsrf($_POST['csrf'] ?? null)) {
            http_response_code(419);
            throw new RuntimeException('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        }
    }

    /** Hentikan dengan halaman 403 bila pengguna tidak punya izin. */
    protected function requirePermission(string $permission): void
    {
        if (!$this->auth->authorize($this->user, $permission)) {
            http_response_code(403);
            $this->render('error_view', [
                'pageTitle' => 'Akses Ditolak',
                'code'      => 403,
                'message'   => "Peran Anda tidak memiliki izin \"$permission\".",
            ]);
            exit;
        }
    }

    protected function input(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    protected function intInput(string $key): int
    {
        return (int) filter_var($this->input($key), FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
    }

    /** Angka desimal; menerima koma sebagai pemisah desimal. */
    protected function floatInput(string $key): float
    {
        $value = filter_var(str_replace(',', '.', $this->input($key)), FILTER_VALIDATE_FLOAT);
        return $value === false ? 0.0 : (float) $value;
    }
}

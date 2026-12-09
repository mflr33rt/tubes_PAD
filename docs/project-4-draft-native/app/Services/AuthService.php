<?php
/**
 * File 11 — app/Services/AuthService.php
 * Logika autentikasi & otorisasi pengguna (berbasis token HMAC + session).
 */

declare(strict_types=1);

class AuthService
{
    private const TOKEN_TTL = 3600; // detik

    /** @var User[] */
    private array $users;
    private string $secret;
    private ?User $currentUser = null;

    /** @param User[] $users */
    public function __construct(array $users, string $secret = 'campus-waste-secret')
    {
        $this->users  = $users;
        $this->secret = $secret;
        if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
            session_start();
        }
    }

    public static function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    /** Mengembalikan token jika berhasil, null jika gagal. */
    public function login(string $email, string $password): ?string
    {
        foreach ($this->users as $user) {
            if (strcasecmp($user->getEmail(), $email) === 0
                && $user->isActive()
                && password_verify($password, $user->getPasswordHash())) {
                $user->touchLastLogin();
                $this->currentUser = $user;
                session_regenerate_id(true); // cegah session fixation
                $token = $this->issueToken($user->getId());
                $_SESSION['auth_token'] = $token;
                return $token;
            }
        }
        return null;
    }

    public function logout(): void
    {
        $this->currentUser = null;
        unset($_SESSION['auth_token']);
    }

    /** Memvalidasi token dan mengembalikan User pemiliknya. */
    public function validateToken(?string $token): ?User
    {
        if (!$token || substr_count($token, '.') !== 2) {
            return null;
        }
        [$uid, $exp, $sig] = explode('.', $token);
        $expected = hash_hmac('sha256', "$uid.$exp", $this->secret);
        if (!hash_equals($expected, $sig) || (int) $exp < time()) {
            return null;
        }
        foreach ($this->users as $user) {
            if ($user->getId() === (int) $uid && $user->isActive()) {
                $this->currentUser = $user;
                return $user;
            }
        }
        return null;
    }

    public function refreshToken(string $token): ?string
    {
        $user = $this->validateToken($token);
        if (!$user) {
            return null;
        }
        $new = $this->issueToken($user->getId());
        $_SESSION['auth_token'] = $new;
        return $new;
    }

    public function authorize(?User $user, string $permission): bool
    {
        return $user !== null && $user->hasPermission($permission);
    }

    public function currentUser(): ?User
    {
        return $this->currentUser ?? $this->validateToken($_SESSION['auth_token'] ?? null);
    }

    /** Token CSRF per sesi untuk setiap form POST. */
    public function csrfToken(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    public function verifyCsrf(?string $token): bool
    {
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function getTokenExpiry(?string $token): ?int
    {
        return $token && substr_count($token, '.') === 2 ? (int) explode('.', $token)[1] : null;
    }

    private function issueToken(int $userId): string
    {
        $exp = time() + self::TOKEN_TTL;
        $sig = hash_hmac('sha256', "$userId.$exp", $this->secret);
        return "$userId.$exp.$sig";
    }
}

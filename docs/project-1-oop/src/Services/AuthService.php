<?php
declare(strict_types=1);

/** Verifikasi login, manajemen token sesi, dan otorisasi berbasis peran. */
class AuthService
{
    /** @var array<string, string> token => username */
    private array $sessions = [];

    public function __construct(private UserRepositoryInterface $repository) {}

    public function register(string $username, string $password, Role $role): User
    {
        if ($this->repository->findByUsername($username) !== null) {
            throw new DomainException("Username '$username' sudah dipakai.");
        }
        $user = new User($username, $password, $role);
        $this->repository->save($user);
        return $user;
    }

    /** @return string token sesi */
    public function login(string $username, string $password): string
    {
        $user = $this->repository->findByUsername($username);
        if ($user === null || !$user->verifyPassword($password)) {
            throw new RuntimeException('Username atau password salah.');
        }
        $token = bin2hex(random_bytes(16));
        $this->sessions[$token] = $username;
        return $token;
    }

    public function logout(string $token): void
    {
        unset($this->sessions[$token]);
    }

    public function getUserByToken(string $token): ?User
    {
        $username = $this->sessions[$token] ?? null;
        return $username === null ? null : $this->repository->findByUsername($username);
    }

    /** Cek apakah pemilik token punya salah satu peran yang diizinkan. */
    public function authorize(string $token, Role ...$allowed): bool
    {
        $user = $this->getUserByToken($token);
        return $user !== null && in_array($user->getRole(), $allowed, true);
    }
}

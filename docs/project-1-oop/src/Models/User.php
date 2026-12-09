<?php
declare(strict_types=1);

class User
{
    private string $passwordHash; // ENKAPSULASI: tidak bisa diakses dari luar

    public function __construct(
        private string $username,
        string $plainPassword,
        private Role $role
    ) {
        $this->setPassword($plainPassword);
    }

    public function getUsername(): string { return $this->username; }
    public function getRole(): Role { return $this->role; }

    public function setPassword(string $plainPassword): void
    {
        if (strlen($plainPassword) < 6) {
            throw new InvalidArgumentException('Password minimal 6 karakter.');
        }
        $this->passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->passwordHash);
    }
}

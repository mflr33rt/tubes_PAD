<?php
declare(strict_types=1);

/** Implementasi penyimpanan user sementara di array (Fase 1, tanpa database). */
class InMemoryUserRepository implements UserRepositoryInterface
{
    /** @var array<string, User> */
    private array $users = [];

    public function save(User $user): void
    {
        $this->users[$user->getUsername()] = $user;
    }

    public function findByUsername(string $username): ?User
    {
        return $this->users[$username] ?? null;
    }
}

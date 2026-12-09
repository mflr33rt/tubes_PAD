<?php
declare(strict_types=1);

/**
 * ABSTRAKSI: AuthService hanya tahu kontrak ini, bukan cara data disimpan
 * (array sekarang, database nanti di fase MVC).
 */
interface UserRepositoryInterface
{
    public function save(User $user): void;
    public function findByUsername(string $username): ?User;
}

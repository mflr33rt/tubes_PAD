<?php
/**
 * File 3 — app/Models/User.php
 * Pilar ENKAPSULASI: seluruh atribut private, akses lewat getter/setter.
 */

declare(strict_types=1);

class User extends BaseModel
{
    /** Matriks hak akses per peran. */
    private const PERMISSIONS = [
        'ADMIN'     => ['*'],
        'COLLECTOR' => ['dashboard.view', 'collection.view', 'collection.create'],
        'SORTER'    => ['dashboard.view', 'sorting.view', 'sorting.create'],
        'MANAGER'   => ['dashboard.view', 'collection.view', 'sorting.view', 'transaction.view', 'transaction.create',
                        'masterdata.view', 'report.view', 'report.create'],
        'AUDITOR'   => ['dashboard.view', 'collection.view', 'sorting.view', 'transaction.view', 'masterdata.view', 'report.view'],
    ];

    private int $id_user;
    private string $name;
    private string $email;
    private string $passwordHash;
    private Role $role;
    private bool $isActive;
    private ?DateTimeImmutable $lastLogin = null;

    public function __construct(
        int $id_user,
        string $name,
        string $email,
        string $passwordHash,
        Role $role,
        bool $isActive = true
    ) {
        $this->id_user      = $id_user;
        $this->name         = $name;
        $this->email        = $email;
        $this->passwordHash = $passwordHash;
        $this->role         = $role;
        $this->isActive     = $isActive;
    }

    // ---- Getter ----
    public function getId(): int                       { return $this->id_user; }
    public function getName(): string                  { return $this->name; }
    public function getEmail(): string                 { return $this->email; }
    public function getPasswordHash(): string          { return $this->passwordHash; }
    public function getRole(): Role                    { return $this->role; }
    public function isActive(): bool                   { return $this->isActive; }
    public function getLastLogin(): ?DateTimeImmutable { return $this->lastLogin; }

    // ---- Setter (dengan validasi) ----
    public function setName(string $name): void
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Nama pengguna tidak boleh kosong.');
        }
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }
        $this->email = $email;
    }

    public function setRole(Role $role): void           { $this->role = $role; }
    public function setActive(bool $isActive): void     { $this->isActive = $isActive; }
    public function setPasswordHash(string $hash): void { $this->passwordHash = $hash; }
    public function touchLastLogin(): void              { $this->lastLogin = new DateTimeImmutable(); }

    public function hasPermission(string $permission): bool
    {
        if (!$this->isActive) {
            return false;
        }
        $granted = self::PERMISSIONS[$this->role->value] ?? [];
        return in_array('*', $granted, true) || in_array($permission, $granted, true);
    }

    public function validate(): bool
    {
        return $this->id_user > 0
            && trim($this->name) !== ''
            && filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false
            && $this->passwordHash !== '';
    }

    public function toArray(): array
    {
        return [
            'id_user'   => $this->id_user,
            'name'      => $this->name,
            'email'     => $this->email,
            'role'      => $this->role->value,
            'roleLabel' => $this->role->label(),
            'isActive'  => $this->isActive,
            'lastLogin' => $this->lastLogin?->format('Y-m-d H:i:s'),
        ];
    }
}

<?php
declare(strict_types=1);

/** Vendor / pengepul eksternal, mis. Karang Taruna Desa Sukapura. */
class Vendor
{
    public function __construct(
        private string $id,
        private string $name,
        private string $contact = '-'
    ) {}

    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getContact(): string { return $this->contact; }
}

<?php
/**
 * File 4 — app/Models/Source.php
 * Titik sumber penghasil sampah di kampus (fakultas, asrama, kantin).
 */

declare(strict_types=1);

class Source extends BaseModel
{
    private int $id_source;
    private string $name;
    private SourceType $type;
    private string $address;
    private string $contactPerson;

    public function __construct(int $id_source, string $name, SourceType $type, string $address, string $contactPerson)
    {
        $this->id_source     = $id_source;
        $this->name          = $name;
        $this->type          = $type;
        $this->address       = $address;
        $this->contactPerson = $contactPerson;
    }

    public function getId(): int              { return $this->id_source; }
    public function getName(): string         { return $this->name; }
    public function getType(): SourceType     { return $this->type; }
    public function getAddress(): string      { return $this->address; }
    public function getContactPerson(): string { return $this->contactPerson; }

    public function setName(string $name): void           { $this->name = $name; }
    public function setAddress(string $address): void     { $this->address = $address; }
    public function setContactPerson(string $cp): void    { $this->contactPerson = $cp; }

    /**
     * Total berat sampah (kg) yang berasal dari sumber ini.
     * @param CollectionProcess[] $collections
     */
    public function getTotalWaste(array $collections): float
    {
        $total = 0.0;
        foreach ($collections as $c) {
            if ($c instanceof CollectionProcess && $c->getSourceId() === $this->id_source) {
                $total += $c->getWeightKg();
            }
        }
        return round($total, 2);
    }

    public function validate(): bool
    {
        return $this->id_source > 0 && trim($this->name) !== '';
    }

    public function toArray(): array
    {
        return [
            'id_source'     => $this->id_source,
            'name'          => $this->name,
            'type'          => $this->type->value,
            'address'       => $this->address,
            'contactPerson' => $this->contactPerson,
        ];
    }
}

<?php
declare(strict_types=1);

/** Mengatur alur antara input router, factory, service, dan view. */
final class WasteController
{
    public function __construct(
        private WasteFactory $factory,
        private WasteManagementService $service,
        private WasteView $view
    ) {}

    /** @param string[] $args */
    public function create(array $args): void
    {
        if (count($args) !== 2) {
            throw new InvalidArgumentException('Format: php main.php waste:create <tipe> <berat-kg>');
        }

        [$type, $weightInput] = $args;
        $normalizedWeight = str_replace(',', '.', $weightInput);
        if (!is_numeric($normalizedWeight)) {
            throw new InvalidArgumentException('Berat harus berupa angka.');
        }

        $waste = $this->factory->create($type, (float) $normalizedWeight);
        $this->service->addWaste($waste);
        $this->view->showCreated($waste);
    }
}

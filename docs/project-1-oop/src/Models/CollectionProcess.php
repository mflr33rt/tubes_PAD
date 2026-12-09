<?php
declare(strict_types=1);

/** Pengumpulan sampah dari Source menuju CollectionPoint (TPS). */
class CollectionProcess extends OperationalProcess
{
    public function __construct(
        string $id,
        private Source $source,
        private CollectionPoint $tps,
        float $weightKg,
        ?DateTimeImmutable $date = null
    ) {
        parent::__construct($id, $weightKg, $date); // validasi berat > 0
    }

    public function getSource(): Source { return $this->source; }
    public function getCollectionPoint(): CollectionPoint { return $this->tps; }

    public function execute(): string
    {
        $this->tps->addLoad($this->weightKg); // bisa melempar OverflowException
        $this->source->addGenerated($this->weightKg);

        $msg = sprintf(
            '[COLLECT %s] %.2f kg dari %s -> %s (utilisasi %.1f%%)',
            $this->id,
            $this->weightKg,
            $this->source->getName(),
            $this->tps->getName(),
            $this->tps->getUtilization()
        );
        if ($this->tps->isFull()) {
            $msg .= "\n  !! ALERT: " . $this->tps->getName() . ' PENUH !!';
        }
        return $msg;
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s | %s | %-22s | %8.2f kg',
            $this->id,
            $this->date->format('Y-m-d'),
            $this->source->getName(),
            $this->weightKg
        );
    }
}

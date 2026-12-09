<?php
/**
 * File 10 — app/Models/Report.php
 * Objek laporan. Dibuat secara terpusat oleh ReportFactory.
 */

declare(strict_types=1);

class Report extends BaseModel
{
    public const SUPPORTED_FORMATS = ['json', 'csv', 'html'];

    private string $id_report;
    private string $title;
    private DateTimeImmutable $generatedAt;
    private string $generatedBy;
    private string $period;
    private array $data;
    private string $type;

    public function __construct(string $id_report, string $type, string $title, string $generatedBy, string $period, array $data)
    {
        $this->id_report   = $id_report;
        $this->type        = $type;
        $this->title       = $title;
        $this->generatedBy = $generatedBy;
        $this->period      = $period;
        $this->data        = $data;
        $this->generatedAt = new DateTimeImmutable();
    }

    public function getId(): string                     { return $this->id_report; }
    public function getType(): string                   { return $this->type; }
    public function getTitle(): string                  { return $this->title; }
    public function getGeneratedAt(): DateTimeImmutable { return $this->generatedAt; }
    public function getGeneratedBy(): string            { return $this->generatedBy; }
    public function getPeriod(): string                 { return $this->period; }
    public function getData(): array                    { return $this->data; }

    /**
     * Mengekspor isi laporan ke format tertentu dan mengembalikan string hasilnya.
     */
    public function export(string $format): string
    {
        $format = strtolower($format);
        if (!in_array($format, self::SUPPORTED_FORMATS, true)) {
            throw new InvalidArgumentException("Format ekspor '$format' tidak didukung.");
        }

        return match ($format) {
            'json' => json_encode($this->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'csv'  => $this->toCsv(),
            'html' => $this->toHtmlTable(),
        };
    }

    private function toCsv(): string
    {
        $rows = $this->data['rows'] ?? $this->data['details'] ?? [];
        if ($rows === []) {
            return '';
        }
        $lines = [implode(',', array_keys($rows[0]))];
        foreach ($rows as $row) {
            $lines[] = implode(',', array_map(
                fn($v) => '"' . str_replace('"', '""', (string) (is_bool($v) ? ($v ? 'ya' : 'tidak') : $v)) . '"',
                $row
            ));
        }
        return implode("\n", $lines);
    }

    private function toHtmlTable(): string
    {
        $rows = $this->data['rows'] ?? $this->data['details'] ?? [];
        if ($rows === []) {
            return '<p>Tidak ada data.</p>';
        }
        $h = fn($v) => htmlspecialchars((string) (is_bool($v) ? ($v ? 'ya' : 'tidak') : $v), ENT_QUOTES, 'UTF-8');
        $html = '<table><thead><tr>';
        foreach (array_keys($rows[0]) as $col) {
            $html .= '<th>' . $h($col) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>' . implode('', array_map(fn($v) => '<td>' . $h($v) . '</td>', $row)) . '</tr>';
        }
        return $html . '</tbody></table>';
    }

    public function validate(): bool
    {
        return trim($this->title) !== '' && trim($this->period) !== '';
    }

    public function toArray(): array
    {
        return [
            'id_report'   => $this->id_report,
            'type'        => $this->type,
            'title'       => $this->title,
            'generatedAt' => $this->generatedAt->format('Y-m-d H:i:s'),
            'generatedBy' => $this->generatedBy,
            'period'      => $this->period,
            'data'        => $this->data,
        ];
    }
}

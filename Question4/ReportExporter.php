<?php

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];

        if ($rows !== []) {
            $first = reset($rows);
            $lines[] = $this->formatHeader(array_keys($first));
            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
            // Blank line so the footer is not read as part of the table
            $lines[] = '';
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
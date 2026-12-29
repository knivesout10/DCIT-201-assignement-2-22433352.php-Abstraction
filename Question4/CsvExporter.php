<?php

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine($row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // fputcsv adds quotes around values that contain commas or spaces
    private function toCsvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $values, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim($line, "\n");
    }
}
<?php

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        // A | inside a value would otherwise start a new column
        $cells = array_map(fn ($value) => str_replace('|', '\\|', (string) $value), $row);

        return '| ' . implode(' | ', $cells) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
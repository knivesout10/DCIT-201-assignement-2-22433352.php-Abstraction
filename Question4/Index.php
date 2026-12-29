<?php

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

header('Content-Type: text/plain');

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10987655', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10987656', 'Name' => 'Efua Ansah', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab_scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
<?php

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $file = "$basename.{$e->getFileExtension()}";
    if (file_put_contents("$folder/$file", $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $file");
    }

    return "output/$file";
}
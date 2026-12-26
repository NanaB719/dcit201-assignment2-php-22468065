<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 4

require_once 'Report.php';

$rows = [
    ["Name" => "Ama", "ID" => "10000001", "Score" => 88],
    ["Name" => "Kofi", "ID" => "10000002", "Score" => 74],
    ["Name" => "Esi", "ID" => "10000003", "Score" => 65],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-26"),
    new MarkdownExporter("Lab Scores", "2026-12-26"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-26");
} catch (Error $e) {
    echo "Blocked: " . $e->getMessage() . "\n";
}
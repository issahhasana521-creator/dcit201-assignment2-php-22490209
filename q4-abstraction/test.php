<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 4: Abstraction - Test Program

require_once __DIR__ . '/ReportExporter.php';

echo "=== Q4: Abstraction ===\n";

$rows = [
    ["StudentID" => "12345678", "Name" => "Ama Mensah", "Score" => 85],
    ["StudentID" => "87654321", "Name" => "Kofi Boateng", "Score" => 72],
    ["StudentID" => "11223344", "Name" => "Esi Danso", "Score" => 91],
];

$csv = new CsvExporter("Lab Scores", "2026-12-01");
$md  = new MarkdownExporter("Lab Scores", "2026-12-01");

echo "--- CSV ---\n" . $csv->export($rows) . "\n\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n\n";

echo "Saved: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab_scores") . "\n";

try {
    new ReportExporter("Title", "2026-12-01");
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
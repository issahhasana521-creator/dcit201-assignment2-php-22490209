<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }
        $columns = array_keys($rows[0]);
        $lines = [];
        $lines[] = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "## {$this->title}\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . implode(" | ", array_map(fn($c) => "---", $columns)) . " |";
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }
    $path = "output/{$basename}.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));
    return $path;
}

// ---------- Testing ----------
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
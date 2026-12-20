<?php
declare(strict_types=1);

/*
 * Name: Kingsley Edudzi Gbeve
 * Student ID: 22454428
 * Question: 4 - Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
        if (trim($title) === '' || trim($date) === '') {
            throw new InvalidArgumentException('Report title and date cannot be empty.');
        }
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('Records: %d | %s', $count, $this->stamp($this->date));
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map([$this, 'escapeCsvValue'], $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'escapeCsvValue'], array_values($row)));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function escapeCsvValue(mixed $value): string
    {
        $text = (string) $value;

        if (strpbrk($text, ",\"\r\n") !== false) {
            return '"' . str_replace('"', '""', $text) . '"';
        }

        return $text;
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $titleLine = '# ' . $this->title;
        $headerLine = '| ' . implode(' | ', array_map([$this, 'escapeMarkdownValue'], $columns)) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $titleLine . PHP_EOL . PHP_EOL . $headerLine . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map([$this, 'escapeMarkdownValue'], array_values($row))) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function escapeMarkdownValue(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $safeBasename = preg_replace('/[^A-Za-z0-9_-]/', '_', $basename) ?? '';

    if ($safeBasename === '') {
        throw new InvalidArgumentException('A valid report basename is required.');
    }

    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create the output directory.');
    }

    $path = $outputDirectory . DIRECTORY_SEPARATOR . $safeBasename . '.' . $e->getFileExtension();
    $written = file_put_contents($path, $e->export($rows));

    if ($written === false) {
        throw new RuntimeException('Could not save the report.');
    }

    return 'output/' . basename($path);
}

echo "=== QUESTION 4: REPORT EXPORTERS ===" . PHP_EOL;
$rows = [
    ['Student ID' => '22454428', 'Name' => 'Kingsley Gbeve', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student ID' => '22450123', 'Name' => 'Ama Mensah', 'Course' => 'DCIT 205', 'Score' => 78],
    ['Student ID' => '22450987', 'Name' => 'Kojo Asare', 'Course' => 'DCIT 209', 'Score' => 69],
];
$date = '2026-12-20';
$csvExporter = new CsvExporter('DCIT 201 Lab Scores', $date);
$markdownExporter = new MarkdownExporter('DCIT 201 Lab Scores', $date);

echo "--- CSV EXPORT ---" . PHP_EOL;
echo $csvExporter->export($rows);
echo 'Saved CSV: ' . saveReport($csvExporter, $rows, 'lab-scores') . PHP_EOL;

echo "--- MARKDOWN EXPORT ---" . PHP_EOL;
echo $markdownExporter->export($rows);
echo 'Saved Markdown: ' . saveReport($markdownExporter, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Direct report', $date);
} catch (Error $error) {
    echo 'Abstract class test: instantiation blocked (' . $error::class . ').' . PHP_EOL;
}

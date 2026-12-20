<?php
declare(strict_types=1);

/*
 * Name: Kingsley Edudzi Gbeve
 * Student ID: 22454428
 * Question: 1 - Encapsulation
 */

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if (!is_finite($score) || $score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

function printResult(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'Accepted' : 'Rejected') . PHP_EOL;
}

echo "=== QUESTION 1: STUDENT ACADEMIC RECORD ===" . PHP_EOL;
$emptyRecord = new StudentRecord('22454429', 'Ama Mensah');
echo 'Average with no scores: ' . number_format($emptyRecord->getAverage(), 2) . PHP_EOL;

$record = new StudentRecord('22454428', '  Kingsley Edudzi Gbeve  ');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;

printResult('Add DCIT 201 score of 85', $record->addScore('DCIT 201', 85.0));
printResult('Add DCIT 205 score of 77', $record->addScore('DCIT 205', 77.0));
printResult('Add DCIT 209 score of 68', $record->addScore('DCIT 209', 68.0));
printResult('Reject score above 100', $record->addScore('DCIT 210', 105.0));
printResult('Reject duplicate course', $record->addScore('DCIT 201', 90.0));
printResult('Reject badly formatted course code', $record->addScore('dcit201', 70.0));

echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 205 grade: ' . $record->getGrade('DCIT 205') . PHP_EOL;
echo 'DCIT 209 grade: ' . $record->getGrade('DCIT 209') . PHP_EOL;
echo 'Unknown course grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name test: ' . $exception->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line Deliberately tests private-property protection. */
    $record->scores;
} catch (Error $error) {
    echo 'Private scores test: access blocked (' . $error::class . ').' . PHP_EOL;
}

try {
    $record->studentId = '12345678';
} catch (Error $error) {
    echo 'Readonly student ID test: change blocked (' . $error::class . ').' . PHP_EOL;
}

try {
    new StudentRecord('12345', 'Invalid ID');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid ID constructor test: ' . $exception->getMessage() . PHP_EOL;
}

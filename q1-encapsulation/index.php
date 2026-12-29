<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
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
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): float
    {
        return $this->scores[$courseCode] ?? 0.0;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) {
            return 0.0;
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }
        $score = $this->scores[$courseCode];
        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default       => "F",
        };
    }
}

// ---------- Testing ----------
echo "=== Q1: Encapsulation ===\n";

$record = new StudentRecord("12345678", "  Ama Mensah  ");
$record->setName("Ama Mensah");
echo "Student: {$record->getName()} ({$record->studentId})\n";

// Valid scores
var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("DCIT 203", 72.5));
var_dump($record->addScore("DCIT 205", 49.0));

// Invalid: above 100
var_dump($record->addScore("DCIT 207", 120.0));

// Invalid: duplicate
var_dump($record->addScore("DCIT 201", 90.0));

// Invalid: bad course code format
var_dump($record->addScore("dcit 201", 70.0));
var_dump($record->addScore("DCIT201", 70.0));

echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 203 grade: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 205 grade: " . $record->getGrade("DCIT 205") . "\n";
echo "DCIT 999 grade: " . $record->getGrade("DCIT 999") . "\n";

// Empty name rejected
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Private $scores cannot be accessed from outside
try {
    echo $record->scores["DCIT 201"];
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Readonly $studentId cannot be changed
try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Invalid student ID
try {
    new StudentRecord("1234", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
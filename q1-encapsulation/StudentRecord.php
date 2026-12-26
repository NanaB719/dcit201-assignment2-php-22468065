<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
        $this->setName($name); // same name check as later changes
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === "") {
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
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode) // e.g. DCIT 201
            || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) {          // already added
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null; // null if not found
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) {
            return 0.0; // avoids dividing by zero
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return "N/A";
        }
        return match (true) { // first true condition wins
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}

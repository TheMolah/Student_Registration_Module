<?php
namespace Tests;

use App\StudentRepositoryInterface;

// A pretend database, used only by tests.
class InMemoryStudentRepository implements StudentRepositoryInterface
{
    private array $students = [];

    public function save(array $student): int
    {
        $id = count($this->students) + 1;
        $this->students[$id] = ['id' => $id] + $student;
        return $id;
    }

    public function findById(int $id): ?array
    {
        return $this->students[$id] ?? null;
    }

    public function findByAdmissionNumber(string $admissionNumber): ?array
    {
        foreach ($this->students as $student) {
            // Ignore capital letters, as our MySQL table does.
            if (strcasecmp($student['admission_number'], $admissionNumber) === 0) {
                return $student;
            }
        }
        return null;
    }

    public function findAll(): array
    {
        return array_values($this->students);
    }
    public function update(int $id, array $student): void
    {
        $this->students[$id] = ['id' => $id] + $student;
    }
    }
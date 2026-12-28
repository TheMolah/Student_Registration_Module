<?php
namespace App;

// What any student storage must be able to do.
interface StudentRepositoryInterface
{
    // Saves a new student and returns the new id.
    public function save(array $student): int;

    // These return null when no student is found.
    public function findById(int $id): ?array;
    public function findByAdmissionNumber(string $admissionNumber): ?array;

    // Returns every student.
    public function findAll(): array;
        // Changes an existing student's details.
    public function update(int $id, array $student): void;
    }
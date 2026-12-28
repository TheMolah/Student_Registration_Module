<?php
namespace App;

class StudentService
{
    private const FIELDS = [
        'admission_number', 'first_name', 'last_name',
        'date_of_birth', 'class_name', 'email',
    ];

    public function __construct(
        private StudentRepositoryInterface $repository,
        private StudentValidator $validator
    ) {
    }

    // Returns the new student's id.
    public function register(array $input): int
    {
        return $this->repository->save($this->check($input));
    }

    public function update(int $id, array $input): void
    {
        if ($this->repository->findById($id) === null) {
            throw new StudentNotFoundException('Student not found.');
        }

        $this->repository->update($id, $this->check($input, $id));
    }

    // Validates and cleans input. $currentId is the student being edited.
    private function check(array $input, ?int $currentId = null): array
    {
        $errors = $this->validator->validate($input);
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $student = $this->clean($input);
        $owner = $this->repository->findByAdmissionNumber($student['admission_number']);

        // It's a duplicate only if the number belongs to someone else.
        if ($owner !== null && (int) $owner['id'] !== $currentId) {
            throw new DuplicateAdmissionNumberException(
                'This admission number is already registered.'
            );
        }

        return $student;
    }

    // Keeps only the expected fields and removes extra spaces.
    private function clean(array $input): array
    {
        $student = [];
        foreach (self::FIELDS as $field) {
            $value = $input[$field] ?? '';
            $student[$field] = is_string($value) ? trim($value) : '';
        }
        return $student;
    }
}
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
        $errors = $this->validator->validate($input);
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $student = $this->clean($input);

        if ($this->repository->findByAdmissionNumber($student['admission_number']) !== null) {
            throw new DuplicateAdmissionNumberException(
                'This admission number is already registered.'
            );
        }

        return $this->repository->save($student);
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
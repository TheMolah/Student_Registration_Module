<?php
namespace App;

use PDO;
use PDOException;
use PDOStatement;

// Stores and fetches students using MySQL.
class StudentRepository implements StudentRepositoryInterface
{
    // The database connection is handed in when the object is created.
    public function __construct(private PDO $pdo)
    {
    }

    public function save(array $student): int
    {
        // Placeholders (:name) keep user input separate from the SQL,
        // which protects against "SQL injection" attacks.
        $statement = $this->pdo->prepare(
            'INSERT INTO students
                (admission_number, first_name, last_name,
                 date_of_birth, class_name, email)
             VALUES
                (:admission_number, :first_name, :last_name,
                 :date_of_birth, :class_name, :email)'
        );

        $this->run($statement, [            
            'admission_number' => $student['admission_number'],
            'first_name'       => $student['first_name'],
            'last_name'        => $student['last_name'],
            'date_of_birth'    => $student['date_of_birth'],
            'class_name'       => $student['class_name'],
            // Store NULL when no email was given.
            'email'            => ($student['email'] ?? '') ?: null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM students WHERE id = :id');
        $statement->execute(['id' => $id]);

        // fetch() gives false if there is no row.
        return $statement->fetch() ?: null;
    }

    public function findByAdmissionNumber(string $admissionNumber): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM students WHERE admission_number = :number'
        );
        $statement->execute(['number' => $admissionNumber]);

        return $statement->fetch() ?: null;
    }

    public function findAll(): array
    {
        return $this->pdo
            ->query('SELECT * FROM students ORDER BY last_name, first_name')
            ->fetchAll();
    }
    public function update(int $id, array $student): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE students SET
                admission_number = :admission_number,
                first_name = :first_name,
                last_name = :last_name,
                date_of_birth = :date_of_birth,
                class_name = :class_name,
                email = :email
             WHERE id = :id' // WHERE limits the change to one student
        );

        $this->run($statement, [
            'id'               => $id,
            'admission_number' => $student['admission_number'],
            'first_name'       => $student['first_name'],
            'last_name'        => $student['last_name'],
            'date_of_birth'    => $student['date_of_birth'],
            'class_name'       => $student['class_name'],
            'email'            => ($student['email'] ?? '') ?: null,
        ]);
    }
        // Runs a save or update, translating MySQL's duplicate error.
    private function run(PDOStatement $statement, array $values): void
    {
        try {
            $statement->execute($values);
        } catch (PDOException $error) {
            // 1062 is MySQL's code for "duplicate entry".
            if (($error->errorInfo[1] ?? null) === 1062) {
                throw new DuplicateAdmissionNumberException(
                    'This admission number is already registered.'
                );
            }
            throw $error; // anything else goes to the global handler
        }
    }
    }
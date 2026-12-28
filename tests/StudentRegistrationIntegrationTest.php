<?php
namespace Tests;

use App\Database;
use App\DuplicateAdmissionNumberException;
use App\StudentRepository;
use App\StudentService;
use App\StudentValidator;
use PDO;
use PHPUnit\Framework\TestCase;

// Uses a real MySQL database, unlike the unit tests.
class StudentRegistrationIntegrationTest extends TestCase
{
    // A separate database, because we delete its data in every test.
    private const TEST_DATABASE = 'student_registration_test';

    private StudentRepository $repository;
    private StudentService $service;

    // Runs before each test.
    protected function setUp(): void
    {
        $config = require __DIR__ . '/../config/database.php';

        $this->createTestDatabase($config);

        // Same settings as the app, but a different database name.
        $config['name'] = self::TEST_DATABASE;
        $pdo = Database::connect($config);

        // Start every test with an empty table.
        $pdo->exec('DELETE FROM students');

        $this->repository = new StudentRepository($pdo);
        $this->service = new StudentService($this->repository, new StudentValidator());
    }

    // Builds the test database from your own schema.sql file.
    private function createTestDatabase(array $config): void
    {
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']}",
            $config['user'],
            $config['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Swap the real database name for the test one.
        $sql = str_replace(
            'student_registration',
            self::TEST_DATABASE,
            file_get_contents(__DIR__ . '/../database/schema.sql')
        );

        // Run the SQL statements one at a time.
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
            $pdo->exec($statement);
        }
    }

    private function student(array $changes = []): array
    {
        return array_merge([
            'admission_number' => 'ADM001',
            'first_name'       => 'Ada',
            'last_name'        => 'Okafor',
            'date_of_birth'    => '2012-05-14',
            'class_name'       => 'JSS 1',
            'email'            => '',
        ], $changes);
    }

    public function testRegisteredStudentIsStoredInDatabase(): void
    {
        $id = $this->service->register($this->student());
        $saved = $this->repository->findById($id);

        $this->assertSame('ADM001', $saved['admission_number']);
        $this->assertNull($saved['email']); // blank email is stored as NULL
    }

    public function testServiceRejectsDuplicate(): void
    {
        $this->service->register($this->student());

        $this->expectException(DuplicateAdmissionNumberException::class);
        $this->service->register($this->student());
    }

    public function testDatabaseAlsoRejectsDuplicate(): void
    {
        // Calling the repository directly skips the PHP check,
        // so only MySQL's UNIQUE rule can stop the second save.
        $this->repository->save($this->student());

        $this->expectException(DuplicateAdmissionNumberException::class);
        $this->repository->save($this->student());
    }

    public function testUpdateIsStoredInDatabase(): void
    {
        $id = $this->service->register($this->student());
        $this->service->update($id, $this->student(['class_name' => 'JSS 2']));

        $saved = $this->repository->findById($id);
        $this->assertSame('JSS 2', $saved['class_name']);
        $this->assertSame('Ada', $saved['first_name']);
    }
}
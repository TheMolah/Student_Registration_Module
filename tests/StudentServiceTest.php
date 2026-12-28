<?php
namespace Tests;

use App\DuplicateAdmissionNumberException;
use App\StudentService;
use App\StudentValidator;
use App\ValidationException;
use PHPUnit\Framework\TestCase;

class StudentServiceTest extends TestCase
{
    private InMemoryStudentRepository $repository;
    private StudentService $service;

    // Runs before every test, giving each one a fresh start.
    protected function setUp(): void
    {
        $this->repository = new InMemoryStudentRepository();
        $this->service = new StudentService($this->repository, new StudentValidator());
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

    public function testRegistersValidStudent(): void
    {
        $id = $this->service->register($this->student());

        $this->assertSame(1, $id);
        $this->assertSame('ADM001', $this->repository->findById($id)['admission_number']);
    }

    public function testRemovesExtraSpaces(): void
    {
        $id = $this->service->register($this->student(['first_name' => '  Ada  ']));

        $this->assertSame('Ada', $this->repository->findById($id)['first_name']);
    }

    public function testRejectsDuplicateAdmissionNumber(): void
    {
        $this->service->register($this->student());

        $this->expectException(DuplicateAdmissionNumberException::class);
        $this->service->register($this->student());
    }

    public function testDuplicateCheckIgnoresCaseAndSpaces(): void
    {
        $this->service->register($this->student());

        $this->expectException(DuplicateAdmissionNumberException::class);
        $this->service->register($this->student(['admission_number' => ' adm001 ']));
    }

    public function testInvalidStudentIsNotSaved(): void
    {
        try {
            $this->service->register($this->student(['first_name' => '']));
            $this->fail('Expected a ValidationException.');
        } catch (ValidationException $error) {
            $this->assertArrayHasKey('first_name', $error->errors);
        }

        $this->assertCount(0, $this->repository->findAll());
    }
    public function testUpdatesStudent(): void
    {
        $id = $this->service->register($this->student());
        $this->service->update($id, $this->student(['class_name' => 'JSS 2']));

        $this->assertSame('JSS 2', $this->repository->findById($id)['class_name']);
    }

    public function testStudentCanKeepOwnAdmissionNumber(): void
    {
        $id = $this->service->register($this->student());
        $this->service->update($id, $this->student(['first_name' => 'Adaeze']));

        $this->assertSame('Adaeze', $this->repository->findById($id)['first_name']);
    }

    public function testUpdateRejectsAnotherStudentsNumber(): void
    {
        $this->service->register($this->student());
        $second = $this->service->register($this->student(['admission_number' => 'ADM002']));

        $this->expectException(\App\DuplicateAdmissionNumberException::class);
        $this->service->update($second, $this->student());
    }

    public function testUpdateRejectsInvalidDetails(): void
    {
        $id = $this->service->register($this->student());

        $this->expectException(ValidationException::class);
        $this->service->update($id, $this->student(['last_name' => '']));
    }

    public function testUpdatingMissingStudentFails(): void
    {
        $this->expectException(\App\StudentNotFoundException::class);
        $this->service->update(999, $this->student());
    }
    }
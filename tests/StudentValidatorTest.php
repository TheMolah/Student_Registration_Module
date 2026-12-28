<?php
namespace Tests;

use App\StudentValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StudentValidatorTest extends TestCase
{
    // A correct student. Each test changes just one thing.
    private function student(array $changes = []): array
    {
        return array_merge([
            'admission_number' => 'ADM001',
            'first_name'       => 'Ada',
            'last_name'        => 'Okafor',
            'date_of_birth'    => '2012-05-14',
            'class_name'       => 'JSS 1',
            'email'            => 'ada@example.com',
        ], $changes);
    }

    private function errors(array $changes = []): array
    {
        return (new StudentValidator())->validate($this->student($changes));
    }

    public function testValidStudentHasNoErrors(): void
    {
        $this->assertSame([], $this->errors());
    }

    // The test below runs once for each of these fields.
    public static function requiredFields(): array
    {
        return [
            ['admission_number'], ['first_name'], ['last_name'],
            ['date_of_birth'], ['class_name'],
        ];
    }

    #[DataProvider('requiredFields')]
    public function testBlankRequiredFieldIsRejected(string $field): void
    {
        $this->assertArrayHasKey($field, $this->errors([$field => '   ']));
    }

    public function testImpossibleDateIsRejected(): void
    {
        $this->assertArrayHasKey('date_of_birth', $this->errors(['date_of_birth' => '2012-02-30']));
    }

    public function testFutureDateIsRejected(): void
    {
        $this->assertArrayHasKey('date_of_birth', $this->errors(['date_of_birth' => '2999-01-01']));
    }

    public function testInvalidEmailIsRejected(): void
    {
        $this->assertArrayHasKey('email', $this->errors(['email' => 'not-an-email']));
    }

    public function testEmailIsOptional(): void
    {
        $this->assertSame([], $this->errors(['email' => '']));
    }

    public function testTooLongAdmissionNumberIsRejected(): void
    {
        $long = str_repeat('A', 31);
        $this->assertArrayHasKey('admission_number', $this->errors(['admission_number' => $long]));
    }

    public function testNonTextValueIsRejected(): void
    {
        $this->assertArrayHasKey('first_name', $this->errors(['first_name' => ['Ada']]));
    }
}
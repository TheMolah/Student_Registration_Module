<?php
namespace App;

// This class has one job: checking student details.
class StudentValidator
{
    // Required fields: name => [label, maximum length].
    private const REQUIRED = [
        'admission_number' => ['Admission number', 30],
        'first_name'       => ['First name', 100],
        'last_name'        => ['Last name', 100],
        'date_of_birth'    => ['Date of birth', 10],
        'class_name'       => ['Class', 50],
    ];

    // Returns a list of errors. An empty list means the data is valid.
    public function validate(array $data): array
    {
        $errors = [];

        foreach (self::REQUIRED as $field => [$label, $max]) {
            $value = $this->clean($data, $field);

            if ($value === '') {
                $errors[$field] = "$label is required.";
            } elseif (mb_strlen($value) > $max) {
                $errors[$field] = "$label must not exceed $max characters.";
            }
        }

        // Only check the date's format if nothing else is wrong with it.
        $date = $this->clean($data, 'date_of_birth');
        if (!isset($errors['date_of_birth'])) {
            if (!$this->isRealDate($date)) {
                $errors['date_of_birth'] = 'Enter a real date as YYYY-MM-DD.';
            } elseif ($date > date('Y-m-d')) {
                $errors['date_of_birth'] = 'Date of birth cannot be in the future.';
            }
        }

        // Email is optional, so check it only when one is given.
        $email = $this->clean($data, 'email');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }

        return $errors;
    }

    // Removes surrounding spaces. Missing or non-text values become ''.
    private function clean(array $data, string $field): string
    {
        $value = $data[$field] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    // Rejects wrong formats and impossible dates such as 30 February.
    private function isRealDate(string $date): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)) {
            return false;
        }
        // checkdate expects month, day, year.
        return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }
}
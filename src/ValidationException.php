<?php
namespace App;

use Exception;

// Thrown when student details are invalid.
class ValidationException extends Exception
{
    // Keeps the list of errors so a page can display them.
    public function __construct(public readonly array $errors)
    {
        parent::__construct('The student details are invalid.');
    }
}
<?php
namespace App;

use Exception;

// Thrown when an admission number is already taken.
class DuplicateAdmissionNumberException extends Exception
{
}
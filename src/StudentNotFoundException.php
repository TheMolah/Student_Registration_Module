<?php
namespace App;

use Exception;

// Thrown when we try to change a student who doesn't exist.
class StudentNotFoundException extends Exception
{
}
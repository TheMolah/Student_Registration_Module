<?php
namespace Tests;

use App\Database;
use PHPUnit\Framework\TestCase;

// A quick check that PHPUnit and autoloading both work.
class SetupTest extends TestCase
{
    // Test method names start with "test".
    public function testApplicationClassesCanBeLoaded(): void
    {
        $this->assertTrue(class_exists(Database::class));
    }
}
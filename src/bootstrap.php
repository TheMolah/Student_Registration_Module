<?php
// Shared setup used by every page.
require __DIR__ . '/../vendor/autoload.php';

// Never show technical error details to visitors.
ini_set('display_errors', '0');

// Runs for any error that a page didn't catch itself.
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error); // full details, for the developer
    http_response_code(500);    // "something went wrong on the server"
    echo 'Sorry, something went wrong. Please try again later.';
});

// A session remembers information between page visits.
session_start();

// A secret token proves a form was sent from our own site (CSRF protection).
$_SESSION['token'] ??= bin2hex(random_bytes(32));

// Makes text safe to display, so typed-in HTML or scripts can't run.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$pdo = App\Database::connect(require __DIR__ . '/../config/database.php');
$repository = new App\StudentRepository($pdo);
$service = new App\StudentService($repository, new App\StudentValidator());
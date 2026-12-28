<?php
require __DIR__ . '/../src/bootstrap.php';

use App\DuplicateAdmissionNumberException;
use App\ValidationException;

$errors = [];
$old = [];

// POST means the form was submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Keep only text values, so the form can show them again.
    $old = array_filter($_POST, 'is_string');

    if (!hash_equals($_SESSION['token'], $old['token'] ?? '')) {
        http_response_code(403);
        exit('Your form has expired. Go back, refresh and try again.');
    }

    try {
        $service->register($_POST);
        // Redirect so that refreshing doesn't submit the form twice.
        header('Location: register.php?success=1');
        exit;
    } catch (ValidationException $error) {
        $errors = $error->errors;
    } catch (DuplicateAdmissionNumberException $error) {
        $errors['admission_number'] = $error->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
</head>
<body>
    <h1>Register a student</h1>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green;">Student registered successfully.</p>
    <?php endif; ?>

    <?php require __DIR__ . '/../src/views/student_form.php'; ?>
</body>
</html>
<p><a href="index.php">Back to list</a></p>
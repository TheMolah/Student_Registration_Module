<?php
require __DIR__ . '/../src/bootstrap.php';

use App\DuplicateAdmissionNumberException;
use App\ValidationException;

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$student = $id ? $repository->findById($id) : null;

if ($student === null) {
    http_response_code(404);
    exit('Student not found. <a href="index.php">Back to list</a>');
}

$errors = [];
$old = $student; // start with the saved details in the form

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = array_filter($_POST, 'is_string');

    // Check the form came from our own site.
    if (!hash_equals($_SESSION['token'], $old['token'] ?? '')) {
        http_response_code(403);
        exit('Your form has expired. Go back, refresh and try again.');
    }

    try {
        $service->update($id, $_POST);
        header("Location: view.php?id=$id");
        exit;
    } catch (ValidationException $error) {
        $errors = $error->errors;
    } catch (DuplicateAdmissionNumberException $error) {
        $errors['admission_number'] = $error->getMessage();
    }
}
?>
<?php $title = 'Edit Student'; require __DIR__ . '/../src/views/header.php'; ?>
<h1>Edit student</h1>
<a href="view.php?id=<?= $id ?>">Cancel</a>
<div class="sheet"><?php require __DIR__ . '/../src/views/student_form.php'; ?></div>
<?php require __DIR__ . '/../src/views/footer.php'; ?>
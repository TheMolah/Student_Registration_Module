<?php
require __DIR__ . '/../src/bootstrap.php';

// Read the id from the address, e.g. view.php?id=1
// filter_input gives false or null if it isn't a whole number.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$student = $id ? $repository->findById($id) : null;

if ($student === null) {
    http_response_code(404); // "not found"
    exit('Student not found. <a href="index.php">Back to list</a>');
}

// label => value
$details = [
    'Admission number' => $student['admission_number'],
    'First name'       => $student['first_name'],
    'Last name'        => $student['last_name'],
    'Date of birth'    => $student['date_of_birth'],
    'Class'            => $student['class_name'],
    'Email'            => $student['email'] ?? 'Not provided',
];
?>
<?php $title = 'Student Details'; require __DIR__ . '/../src/views/header.php'; ?>
<h1>Student details</h1>
<a href="index.php">Back to list</a>
<dl class="sheet">
    <?php foreach ($details as $label => $value): ?>
        <dt><?= $label ?></dt>
        <dd><?= e($value) ?></dd>
    <?php endforeach; ?>
</dl>
<a class="button" href="edit.php?id=<?= (int) $student['id'] ?>">Edit student</a>
<?php require __DIR__ . '/../src/views/footer.php'; ?>
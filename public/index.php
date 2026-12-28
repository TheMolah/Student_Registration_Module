<?php
require __DIR__ . '/../src/bootstrap.php';

// Get every student, sorted by name.
$students = $repository->findAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>
    <p><a href="register.php">Register a student</a></p>

    <?php if ($students === []): ?>
        <p>No students registered yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Admission number</th>
                <th>Name</th>
                <th>Class</th>
                <th>Action</th>
            </tr>
            <!-- One table row for each student -->
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= e($student['admission_number']) ?></td>
                    <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                    <td><?= e($student['class_name']) ?></td>
                    <!-- (int) makes sure the id is only a number -->
                    <td><a href="view.php?id=<?= (int) $student['id'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
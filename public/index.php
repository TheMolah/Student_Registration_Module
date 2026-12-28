<?php
require __DIR__ . '/../src/bootstrap.php';

// Get every student, sorted by name.
$students = $repository->findAll();
?>
<?php $title = 'Students'; require __DIR__ . '/../src/views/header.php'; ?>
<h1>Students</h1>
<a class="button" href="register.php">Register a student</a>

<div class="sheet">
<?php if ($students === []): ?>
    <p>No students yet. Register your first student to start the list.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Admission number</th><th>Name</th><th>Class</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= e($student['admission_number']) ?></td>
                <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                <td><?= e($student['class_name']) ?></td>
                <td><a href="view.php?id=<?= (int) $student['id'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../src/views/footer.php'; ?>
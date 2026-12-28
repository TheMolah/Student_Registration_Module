<!-- Expects $old (typed values) and $errors from the page using it. -->
<form method="post" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">

    <?php
    // field name => [label, input type]
    $fields = [
        'admission_number' => ['Admission number', 'text'],
        'first_name'       => ['First name', 'text'],
        'last_name'        => ['Last name', 'text'],
        'date_of_birth'    => ['Date of birth', 'date'],
        'class_name'       => ['Class', 'text'],
        'email'            => ['Email (optional)', 'email'],
    ];
    foreach ($fields as $name => [$label, $type]): ?>
        <p>
            <label for="<?= $name ?>"><?= $label ?></label><br>
            <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
                   value="<?= e($old[$name] ?? '') ?>">
            <?php if (isset($errors[$name])): ?>
                <span style="color: red;"><?= e($errors[$name]) ?></span>
            <?php endif; ?>
        </p>
    <?php endforeach; ?>

    <button type="submit">Save student</button>
</form>
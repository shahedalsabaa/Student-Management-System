<?php
// Shared page, table and form markup.
function pageStart($title) {
    $notice = takeFlash();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">Student Management System</a>
            <nav aria-label="Main navigation">
                <a href="index.php">Students</a>
                <a href="search.php">Search</a>
                <a href="add.php" class="button">Add student</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <h1><?= e($title) ?></h1>
        <?php if ($notice): ?>
            <p class="alert <?= e($notice[1]) ?>" role="status"><?= e($notice[0]) ?></p>
        <?php endif; ?>
    <?php
}

function pageEnd() {
    echo '</main></body></html>';
}

function showErrors($errors) {
    if (!$errors) return;
    echo '<ul class="alert error" role="alert">';
    foreach ($errors as $message) echo '<li>' . e($message) . '</li>';
    echo '</ul>';
}

function studentForm($name, $email, $major, $button) {
    ?>
<form method="post" class="panel form-panel">
    <?php tokenInput(); ?>
    <label for="name">Full name</label>
    <input id="name" name="name" maxlength="100" value="<?= e($name) ?>" required>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" maxlength="254" value="<?= e($email) ?>" required>
    <label for="major">Major</label>
    <input id="major" name="major" maxlength="100" value="<?= e($major) ?>" required>
    <div class="actions form-actions">
        <button type="submit"><?= e($button) ?></button>
        <a class="button secondary" href="index.php">Cancel</a>
    </div>
</form>
    <?php
}

function studentTable($students) {
    ?>
<div class="panel table-panel">
    <table aria-label="Student records">
        <thead><tr>
            <th scope="col">ID</th><th scope="col">Name</th><th scope="col">Email</th>
            <th scope="col">Major</th><th scope="col">Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td data-label="ID"><?= (int) $student['id'] ?></td>
                <td data-label="Name"><?= e($student['name']) ?></td>
                <td data-label="Email"><?= e($student['email']) ?></td>
                <td data-label="Major"><?= e($student['major']) ?></td>
                <td><div class="actions">
                    <a class="button secondary" href="edit.php?id=<?= (int) $student['id'] ?>">Edit</a>
                    <a class="button danger" href="delete.php?id=<?= (int) $student['id'] ?>">Delete</a>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
    <?php
}

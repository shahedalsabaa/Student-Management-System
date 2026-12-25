<?php
require 'db.php';
require 'layout.php';

$student = findStudent($pdo);
$errors = [];

// Opening the page only shows confirmation. It cannot delete a student.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    try {
        $query = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $query->execute([$student['id']]);
        if ($query->rowCount()) {
            flash('Student deleted successfully.');
        } else {
            flash('Student not found.', 'error');
        }
        goHome();
    } catch (PDOException $error) {
        $errors[] = 'Could not delete the student. Please try again.';
    }
}

pageStart('Delete student');
showErrors($errors);
?>
<form method="post" class="panel form-panel">
    <?php tokenInput(); ?>
    <p>Delete <strong><?= e($student['name']) ?></strong> (<?= e($student['email']) ?>)?</p>
    <p class="muted">This action cannot be undone.</p>
    <div class="actions form-actions">
        <a class="button secondary" href="index.php">Cancel</a>
        <button type="submit" class="danger">Yes, delete student</button>
    </div>
</form>
<?php pageEnd(); ?>

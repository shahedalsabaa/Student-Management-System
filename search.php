<?php
require 'db.php';
require 'layout.php';

$term = field($_GET, 'q');
$students = [];
$errors = [];

if ($term !== '') {
    if (!preg_match('/\A.{1,100}\z/us', $term)) {
        $errors[] = 'Use up to 100 characters for your search.';
    } else {
        // Treat percent and underscore as literal characters in the search box.
        $match = '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $query = $pdo->prepare(
            "SELECT id, name, email, major FROM students
             WHERE name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' OR major LIKE ? ESCAPE '!'
             ORDER BY id"
        );
        $query->execute([$match, $match, $match]);
        $students = $query->fetchAll();
    }
}

pageStart('Search students');
showErrors($errors);
?>
<form method="get" class="panel search-form">
    <label for="q">Search by name, email or major</label>
    <div class="search-controls">
        <input id="q" name="q" type="search" maxlength="100" value="<?= e($term) ?>" required>
        <button type="submit">Search</button>
    </div>
</form>
<?php if ($term !== '' && !$errors): ?>
    <?php if ($students): ?>
        <p class="muted"><?= count($students) ?> result(s)</p>
        <?php studentTable($students); ?>
    <?php else: ?>
        <p class="panel empty">No students match your search.</p>
    <?php endif; ?>
<?php endif; ?>
<?php pageEnd(); ?>

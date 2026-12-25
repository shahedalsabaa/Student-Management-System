<?php
require 'db.php';
require 'layout.php';

$perPage = 10;
$total = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$lastPage = max(1, (int) ceil($total / $perPage));
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
$page = min($lastPage, max(1, $page));
$offset = ($page - 1) * $perPage;

$query = $pdo->prepare('SELECT id, name, email, major FROM students ORDER BY id LIMIT :size OFFSET :start');
$query->bindValue(':size', $perPage, PDO::PARAM_INT);
$query->bindValue(':start', $offset, PDO::PARAM_INT);
$query->execute();
$students = $query->fetchAll();

pageStart('Students');
if (!$students) {
    echo '<p class="panel empty">No students yet. Use Add student to create a record.</p>';
} else {
    echo '<p class="muted">Showing ' . ($offset + 1) . '–' . ($offset + count($students)) . ' of ' . $total . ' students</p>';
    studentTable($students);
}
?>
<?php if ($lastPage > 1): ?>
    <nav class="pagination" aria-label="Student pages">
        <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">Previous</a><?php endif; ?>
        <?php for ($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++): ?>
            <?php if ($i === $page): ?>
                <span class="current" aria-current="page"><?= $i ?></span>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $lastPage): ?><a href="?page=<?= $page + 1 ?>">Next</a><?php endif; ?>
    </nav>
<?php endif; ?>
<?php pageEnd(); ?>

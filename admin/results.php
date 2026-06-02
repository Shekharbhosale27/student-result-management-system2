<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query('UPDATE results SET status = "published" WHERE status = "submitted"');
    query('INSERT INTO notifications (college_id, user_role, title, message, channel) VALUES (1, "student", "Results published", "Your latest marks are available in the portal.", "app")');
    audit('results_published');
    $message = 'Submitted results were published and notifications were queued.';
}
$results = all_rows(
    'SELECT st.usn, st.name student, sub.code, e.name exam, r.marks_obtained, e.max_marks, r.percentage, r.grade, r.status
     FROM results r JOIN students st ON st.id=r.student_id JOIN subjects sub ON sub.id=r.subject_id JOIN exams e ON e.id=r.exam_id
     ORDER BY r.updated_at DESC LIMIT 100'
);
$title = 'Manage Results';
$pageHeading = 'Results';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="panel">
    <div class="panel-head">
        <h2>Result Publishing</h2>
        <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="button button-primary">Publish Submitted Marks</button></form>
    </div>
    <table>
        <thead><tr><th>USN</th><th>Student</th><th>Subject</th><th>Exam</th><th>Marks</th><th>Grade</th><th>Status</th></tr></thead>
        <tbody><?php foreach ($results as $r): ?><tr><td><?= e($r['usn']) ?></td><td><?= e($r['student']) ?></td><td><?= e($r['code']) ?></td><td><?= e($r['exam']) ?></td><td><?= e($r['marks_obtained']) ?>/<?= e($r['max_marks']) ?></td><td><span class="pill"><?= e($r['grade']) ?></span></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?></tbody>
    </table>
    <div class="export-row">
        <a class="button button-secondary" href="../api/export-results.php">Export Excel CSV</a>
        <a class="button button-ghost" href="../api/backup-database.php">Backup Database</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


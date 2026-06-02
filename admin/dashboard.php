<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$title = 'Admin Dashboard';
$pageHeading = 'Admin Dashboard';
$stats = [
    'Students' => one('SELECT COUNT(*) c FROM students')['c'] ?? 0,
    'Teachers' => one('SELECT COUNT(*) c FROM teachers')['c'] ?? 0,
    'Subjects' => one('SELECT COUNT(*) c FROM subjects')['c'] ?? 0,
    'Published Results' => one('SELECT COUNT(*) c FROM results WHERE status = "published"')['c'] ?? 0,
];
$toppers = all_rows(
    'SELECT st.usn, st.name, ROUND(AVG(r.percentage), 1) avg_score
     FROM students st JOIN results r ON r.student_id = st.id
     WHERE r.status = "published"
     GROUP BY st.id ORDER BY avg_score DESC LIMIT 5'
);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<section class="stat-grid">
    <?php foreach ($stats as $label => $value): ?>
        <article class="stat-card"><span><?= e($label) ?></span><strong><?= e((string) $value) ?></strong></article>
    <?php endforeach; ?>
</section>
<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-head"><h2>Topper Students</h2><a href="analytics.php">View analytics</a></div>
        <table>
            <thead><tr><th>USN</th><th>Name</th><th>Average</th></tr></thead>
            <tbody>
            <?php foreach ($toppers as $student): ?>
                <tr><td><?= e($student['usn']) ?></td><td><?= e($student['name']) ?></td><td><span class="pill"><?= e($student['avg_score']) ?>%</span></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="panel action-panel">
        <h2>Management</h2>
        <a class="quick-action" href="students.php">Add/Edit/Delete Students</a>
        <a class="quick-action" href="teachers.php">Add/Edit/Delete Teachers</a>
        <a class="quick-action" href="subjects.php">Departments, Semesters, Subjects</a>
        <a class="quick-action" href="results.php">Publish Results and Send Notifications</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


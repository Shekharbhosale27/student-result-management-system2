<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('teacher');
$teacherId = (int) current_user()['id'];
$subjects = all_rows(
    'SELECT sub.id, sub.code, sub.name, ay.label
     FROM teacher_subjects ts JOIN subjects sub ON sub.id=ts.subject_id JOIN academic_years ay ON ay.id=ts.academic_year_id
     WHERE ts.teacher_id = :teacher_id ORDER BY sub.code',
    ['teacher_id' => $teacherId]
);
$title = 'Teacher Dashboard';
$pageHeading = 'Teacher Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<section class="stat-grid">
    <article class="stat-card"><span>Assigned Subjects</span><strong><?= count($subjects) ?></strong></article>
    <article class="stat-card"><span>Pending Submissions</span><strong><?= e((string) (one('SELECT COUNT(*) c FROM results WHERE teacher_id=:id AND status="draft"', ['id' => $teacherId])['c'] ?? 0)) ?></strong></article>
    <article class="stat-card"><span>Submitted Marks</span><strong><?= e((string) (one('SELECT COUNT(*) c FROM results WHERE teacher_id=:id AND status="submitted"', ['id' => $teacherId])['c'] ?? 0)) ?></strong></article>
</section>
<section class="panel">
    <div class="panel-head"><h2>Assigned Subjects</h2><a class="button button-primary" href="marks.php">Enter Marks</a></div>
    <div class="cards">
        <?php foreach ($subjects as $subject): ?>
            <article class="subject-card"><strong><?= e($subject['code']) ?></strong><span><?= e($subject['name']) ?></span><small><?= e($subject['label']) ?></small></article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


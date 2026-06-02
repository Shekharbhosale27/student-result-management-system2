<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../services/ResultService.php';
require_role('student');
$studentId = (int) current_user()['id'];
$student = one('SELECT st.*, d.name department, se.title semester FROM students st JOIN departments d ON d.id=st.department_id JOIN semesters se ON se.id=st.semester_id WHERE st.id=:id', ['id' => $studentId]);
$summary = (new ResultService())->studentSummary($studentId);
$notifications = all_rows('SELECT title, message, created_at FROM notifications WHERE user_role IN ("student","all") ORDER BY created_at DESC LIMIT 5');
$title = 'Student Dashboard';
$pageHeading = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<section class="result-card dashboard-result">
    <div class="result-head">
        <div><p class="eyebrow"><?= e($student['usn']) ?></p><h2><?= e($student['name']) ?></h2><span><?= e($student['department']) ?> &middot; <?= e($student['semester']) ?></span></div>
        <div class="cgpa"><?= e((string) round(($summary['average'] / 10), 2)) ?><small>CGPA</small></div>
    </div>
    <div class="stat-grid">
        <article><strong><?= e((string) $summary['average']) ?>%</strong><span>Overall</span></article>
        <article><strong><?= e((string) $summary['attendance']) ?>%</strong><span>Attendance</span></article>
        <article><strong><?= e($summary['prediction']['risk']) ?></strong><span>AI Prediction</span></article>
    </div>
</section>
<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-head"><h2>Marks</h2><a class="button button-secondary" href="../api/result-pdf.php">Download PDF</a></div>
        <table><thead><tr><th>Subject</th><th>Exam</th><th>Marks</th><th>Grade</th></tr></thead><tbody><?php foreach ($summary['rows'] as $r): ?><tr><td><?= e($r['code']) ?> - <?= e($r['subject_name']) ?></td><td><?= e($r['exam_name']) ?></td><td><?= e($r['marks_obtained']) ?>/<?= e($r['max_marks']) ?></td><td><span class="pill"><?= e($r['grade']) ?></span></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <div class="panel">
        <div class="panel-head"><h2>Performance Chart</h2></div>
        <canvas class="chart" data-result-chart='<?= e(json_encode(array_column($summary['rows'], 'percentage'), JSON_THROW_ON_ERROR)) ?>'></canvas>
        <p class="muted"><?= e($summary['prediction']['message']) ?></p>
    </div>
    <div class="panel notifications">
        <div class="panel-head"><h2>Notifications</h2></div>
        <?php foreach ($notifications as $n): ?><article><strong><?= e($n['title']) ?></strong><span><?= e($n['message']) ?></span><small><?= e($n['created_at']) ?></small></article><?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

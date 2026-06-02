<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../services/ResultService.php';

$student = null;
$summary = null;
$usn = trim((string) ($_GET['usn'] ?? ''));
if ($usn !== '') {
    $student = one(
        'SELECT st.*, d.name AS department, se.title AS semester
         FROM students st
         JOIN departments d ON d.id = st.department_id
         JOIN semesters se ON se.id = st.semester_id
         WHERE st.usn = :usn AND st.is_active = 1 LIMIT 1',
        ['usn' => $usn]
    );
    if ($student) {
        $summary = (new ResultService())->studentSummary((int) $student['id']);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Result</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="../assets/js/app.js" defer></script>
</head>
<body class="public-page">
    <nav class="public-nav">
        <a class="brand" href="index.php"><span class="brand-mark">A</span><span><strong>Aster SRMS</strong><small>Result Search</small></span></a>
        <a class="button button-primary" href="login.php?role=student">Login</a>
    </nav>
    <section class="search-panel">
        <h1>Search student result</h1>
        <form class="search-form" method="get">
            <input name="usn" value="<?= e($usn) ?>" placeholder="Enter USN, e.g. AST21CS001" required>
            <button class="button button-primary">Search</button>
        </form>
    </section>

    <?php if ($usn && !$student): ?>
        <div class="alert error result-wrap">No published result found for this USN.</div>
    <?php endif; ?>

    <?php if ($student && $summary): ?>
        <section class="result-wrap result-card">
            <div class="result-head">
                <div>
                    <p class="eyebrow"><?= e($student['usn']) ?></p>
                    <h2><?= e($student['name']) ?></h2>
                    <span><?= e($student['department']) ?> &middot; <?= e($student['semester']) ?></span>
                </div>
                <div class="cgpa"><?= e((string) round(($summary['average'] / 10), 2)) ?><small>CGPA</small></div>
            </div>
            <div class="stat-grid">
                <article><strong><?= e((string) $summary['average']) ?>%</strong><span>Average</span></article>
                <article><strong><?= e((string) $summary['attendance']) ?>%</strong><span>Attendance</span></article>
                <article><strong><?= e($summary['prediction']['risk']) ?></strong><span>AI Prediction</span></article>
            </div>
            <div class="table-card">
                <table>
                    <thead><tr><th>Subject</th><th>Exam</th><th>Marks</th><th>Grade</th><th>Remarks</th></tr></thead>
                    <tbody>
                    <?php foreach ($summary['rows'] as $row): ?>
                        <tr>
                            <td><?= e($row['code']) ?> - <?= e($row['subject_name']) ?></td>
                            <td><?= e($row['exam_name']) ?></td>
                            <td><?= e($row['marks_obtained']) ?>/<?= e($row['max_marks']) ?></td>
                            <td><span class="pill"><?= e($row['grade']) ?></span></td>
                            <td><?= e($row['remarks']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <canvas class="chart" data-result-chart='<?= e(json_encode(array_column($summary['rows'], 'percentage'), JSON_THROW_ON_ERROR)) ?>'></canvas>
            <div class="qr-box">QR: <?= e($student['usn']) ?>-<?= date('Ymd') ?></div>
        </section>
    <?php endif; ?>
</body>
</html>

<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$title = 'Result Analytics';
$pageHeading = 'Analytics';
$subjectAverages = all_rows(
    'SELECT sub.code, ROUND(AVG(r.percentage), 1) avg_score
     FROM results r JOIN subjects sub ON sub.id=r.subject_id
     WHERE r.status IN ("submitted","published")
     GROUP BY sub.id ORDER BY sub.code'
);
$rankList = all_rows(
    'SELECT st.usn, st.name, ROUND(AVG(r.percentage), 1) avg_score, RANK() OVER (ORDER BY AVG(r.percentage) DESC) rank_no
     FROM students st JOIN results r ON r.student_id = st.id
     WHERE r.status IN ("submitted","published")
     GROUP BY st.id ORDER BY avg_score DESC LIMIT 20'
);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-head"><h2>Subject Performance</h2></div>
        <canvas class="chart" data-labels='<?= e(json_encode(array_column($subjectAverages, 'code'), JSON_THROW_ON_ERROR)) ?>' data-values='<?= e(json_encode(array_column($subjectAverages, 'avg_score'), JSON_THROW_ON_ERROR)) ?>'></canvas>
    </div>
    <div class="panel">
        <div class="panel-head"><h2>Rank List</h2></div>
        <table>
            <thead><tr><th>Rank</th><th>USN</th><th>Name</th><th>Average</th></tr></thead>
            <tbody><?php foreach ($rankList as $r): ?><tr><td><?= e($r['rank_no']) ?></td><td><?= e($r['usn']) ?></td><td><?= e($r['name']) ?></td><td><span class="pill"><?= e($r['avg_score']) ?>%</span></td></tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


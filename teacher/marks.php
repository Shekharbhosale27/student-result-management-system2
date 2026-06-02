<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../services/ResultService.php';
require_once __DIR__ . '/../services/MailerService.php';
require_once __DIR__ . '/../services/SmsService.php';
require_role('teacher');
$teacherId = (int) current_user()['id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $exam = one('SELECT max_marks FROM exams WHERE id=:id', ['id' => (int) $_POST['exam_id']]);
    (new ResultService())->upsertMark(
        (int) $_POST['student_id'],
        (int) $_POST['subject_id'],
        (int) $_POST['exam_id'],
        $teacherId,
        (float) $_POST['marks'],
        (float) ($exam['max_marks'] ?? 100),
        trim((string) $_POST['remarks'])
    );
    $student = one('SELECT name, email, phone FROM students WHERE id=:id', ['id' => (int) $_POST['student_id']]);
    if ($student) {
        (new MailerService())->send($student['email'], 'Marks submitted', '<p>Your latest marks have been submitted in Aster SRMS.</p>');
        (new SmsService())->send($student['phone'], 'Your latest marks were submitted in Aster SRMS.');
    }
    audit('marks_submitted', 'result');
    $message = 'Marks saved and notification sent.';
}
$subjects = all_rows('SELECT sub.id, sub.code, sub.name FROM teacher_subjects ts JOIN subjects sub ON sub.id=ts.subject_id WHERE ts.teacher_id=:id', ['id' => $teacherId]);
$students = all_rows('SELECT id, usn, name FROM students WHERE is_active=1 ORDER BY usn');
$exams = all_rows('SELECT id, name, max_marks FROM exams ORDER BY id');
$recent = all_rows(
    'SELECT st.usn, st.name student, sub.code, e.name exam, r.marks_obtained, r.grade, r.status
     FROM results r JOIN students st ON st.id=r.student_id JOIN subjects sub ON sub.id=r.subject_id JOIN exams e ON e.id=r.exam_id
     WHERE r.teacher_id=:id ORDER BY r.updated_at DESC LIMIT 30',
    ['id' => $teacherId]
);
$title = 'Enter Marks';
$pageHeading = 'Marks Entry';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="form-grid">
    <form method="post" class="panel stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <h2>Add/Edit Marks</h2>
        <label>Student<select name="student_id"><?php foreach ($students as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['usn']) ?> - <?= e($s['name']) ?></option><?php endforeach; ?></select></label>
        <label>Subject<select name="subject_id"><?php foreach ($subjects as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['code']) ?> - <?= e($s['name']) ?></option><?php endforeach; ?></select></label>
        <label>Exam<select name="exam_id"><?php foreach ($exams as $eRow): ?><option value="<?= e($eRow['id']) ?>"><?= e($eRow['name']) ?> / <?= e($eRow['max_marks']) ?></option><?php endforeach; ?></select></label>
        <label>Marks<input required type="number" step="0.01" name="marks"></label>
        <label>Remarks<textarea name="remarks"></textarea></label>
        <button class="button button-primary">Submit Final Marks</button>
        <a class="button button-secondary" href="../templates/marks-upload-template.csv">Download Excel CSV Template</a>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Recent Marks</h2><input class="table-search" placeholder="Search"></div>
        <table data-filterable>
            <thead><tr><th>USN</th><th>Student</th><th>Subject</th><th>Exam</th><th>Marks</th><th>Grade</th><th>Status</th></tr></thead>
            <tbody><?php foreach ($recent as $r): ?><tr><td><?= e($r['usn']) ?></td><td><?= e($r['student']) ?></td><td><?= e($r['code']) ?></td><td><?= e($r['exam']) ?></td><td><?= e($r['marks_obtained']) ?></td><td><span class="pill"><?= e($r['grade']) ?></span></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('teacher');
$teacherId = (int) current_user()['id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query(
        'INSERT INTO attendance (student_id, subject_id, teacher_id, attended_classes, total_classes, attendance_date, remarks)
         VALUES (:student_id, :subject_id, :teacher_id, :attended, :total, :date, :remarks)
         ON DUPLICATE KEY UPDATE attended_classes=VALUES(attended_classes), total_classes=VALUES(total_classes), remarks=VALUES(remarks)',
        [
            'student_id' => (int) $_POST['student_id'],
            'subject_id' => (int) $_POST['subject_id'],
            'teacher_id' => $teacherId,
            'attended' => (int) $_POST['attended_classes'],
            'total' => (int) $_POST['total_classes'],
            'date' => $_POST['attendance_date'],
            'remarks' => trim((string) $_POST['remarks']),
        ]
    );
    audit('attendance_saved', 'attendance');
    $message = 'Attendance saved.';
}
$subjects = all_rows('SELECT sub.id, sub.code, sub.name FROM teacher_subjects ts JOIN subjects sub ON sub.id=ts.subject_id WHERE ts.teacher_id=:id', ['id' => $teacherId]);
$students = all_rows('SELECT id, usn, name FROM students WHERE is_active=1 ORDER BY usn');
$attendance = all_rows(
    'SELECT st.usn, st.name, sub.code, a.attended_classes, a.total_classes, a.attendance_date
     FROM attendance a JOIN students st ON st.id=a.student_id JOIN subjects sub ON sub.id=a.subject_id
     WHERE a.teacher_id=:id ORDER BY a.attendance_date DESC LIMIT 40',
    ['id' => $teacherId]
);
$title = 'Attendance';
$pageHeading = 'Attendance';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="form-grid">
    <form method="post" class="panel stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <h2>Manage Attendance</h2>
        <label>Student<select name="student_id"><?php foreach ($students as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['usn']) ?> - <?= e($s['name']) ?></option><?php endforeach; ?></select></label>
        <label>Subject<select name="subject_id"><?php foreach ($subjects as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['code']) ?> - <?= e($s['name']) ?></option><?php endforeach; ?></select></label>
        <label>Date<input type="date" name="attendance_date" value="<?= date('Y-m-d') ?>"></label>
        <label>Attended Classes<input type="number" name="attended_classes" value="1"></label>
        <label>Total Classes<input type="number" name="total_classes" value="1"></label>
        <label>Remarks<textarea name="remarks"></textarea></label>
        <button class="button button-primary">Save Attendance</button>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Attendance Log</h2></div>
        <table><thead><tr><th>Date</th><th>USN</th><th>Name</th><th>Subject</th><th>Attendance</th></tr></thead><tbody><?php foreach ($attendance as $a): ?><tr><td><?= e($a['attendance_date']) ?></td><td><?= e($a['usn']) ?></td><td><?= e($a['name']) ?></td><td><?= e($a['code']) ?></td><td><?= e($a['attended_classes']) ?>/<?= e($a['total_classes']) ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


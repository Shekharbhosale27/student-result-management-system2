<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query(
        'INSERT INTO subjects (department_id, semester_id, code, name, credits, has_lab)
         VALUES (:department_id, :semester_id, :code, :name, :credits, :has_lab)',
        [
            'department_id' => (int) $_POST['department_id'],
            'semester_id' => (int) $_POST['semester_id'],
            'code' => strtoupper(trim((string) $_POST['code'])),
            'name' => trim((string) $_POST['name']),
            'credits' => (float) $_POST['credits'],
            'has_lab' => isset($_POST['has_lab']) ? 1 : 0,
        ]
    );
    audit('subject_created', 'subject');
    $message = 'Subject added successfully.';
}
$subjects = all_rows('SELECT s.*, d.name department, se.title semester FROM subjects s JOIN departments d ON d.id=s.department_id JOIN semesters se ON se.id=s.semester_id ORDER BY s.code');
$departments = all_rows('SELECT id, name FROM departments ORDER BY name');
$semesters = all_rows('SELECT id, title FROM semesters ORDER BY number');
$title = 'Manage Subjects';
$pageHeading = 'Subjects';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="form-grid">
    <form method="post" class="panel stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <h2>Add Subject</h2>
        <label>Code<input required name="code"></label>
        <label>Name<input required name="name"></label>
        <label>Credits<input required type="number" step="0.5" name="credits" value="3"></label>
        <label>Department<select name="department_id"><?php foreach ($departments as $d): ?><option value="<?= e($d['id']) ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></label>
        <label>Semester<select name="semester_id"><?php foreach ($semesters as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['title']) ?></option><?php endforeach; ?></select></label>
        <label class="check"><input type="checkbox" name="has_lab"> Has lab exam</label>
        <button class="button button-primary">Save Subject</button>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Subject Catalog</h2><input class="table-search" placeholder="Search"></div>
        <table data-filterable>
            <thead><tr><th>Code</th><th>Name</th><th>Department</th><th>Semester</th><th>Credits</th><th>Lab</th></tr></thead>
            <tbody><?php foreach ($subjects as $s): ?><tr><td><?= e($s['code']) ?></td><td><?= e($s['name']) ?></td><td><?= e($s['department']) ?></td><td><?= e($s['semester']) ?></td><td><?= e($s['credits']) ?></td><td><?= $s['has_lab'] ? 'Yes' : 'No' ?></td></tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


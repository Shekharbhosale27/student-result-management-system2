<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query(
        'INSERT INTO students (college_id, department_id, semester_id, usn, name, email, phone, password_hash, admission_year)
         VALUES (1, :department_id, :semester_id, :usn, :name, :email, :phone, :password_hash, :admission_year)',
        [
            'department_id' => (int) $_POST['department_id'],
            'semester_id' => (int) $_POST['semester_id'],
            'usn' => strtoupper(trim((string) $_POST['usn'])),
            'name' => trim((string) $_POST['name']),
            'email' => trim((string) $_POST['email']),
            'phone' => trim((string) $_POST['phone']),
            'password_hash' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT),
            'admission_year' => (int) $_POST['admission_year'],
        ]
    );
    audit('student_created', 'student');
    $message = 'Student added successfully.';
}
$students = all_rows(
    'SELECT st.*, d.name AS department, se.title AS semester
     FROM students st JOIN departments d ON d.id = st.department_id JOIN semesters se ON se.id = st.semester_id
     ORDER BY st.created_at DESC LIMIT 50'
);
$departments = all_rows('SELECT id, name FROM departments ORDER BY name');
$semesters = all_rows('SELECT id, title FROM semesters ORDER BY number');
$title = 'Manage Students';
$pageHeading = 'Students';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="form-grid">
    <form method="post" class="panel stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <h2>Add Student</h2>
        <div class="two-col">
            <label>USN<input required name="usn"></label>
            <label>Name<input required name="name"></label>
            <label>Email<input required type="email" name="email"></label>
            <label>Phone<input required name="phone"></label>
            <label>Department<select name="department_id"><?php foreach ($departments as $d): ?><option value="<?= e($d['id']) ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></label>
            <label>Semester<select name="semester_id"><?php foreach ($semesters as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['title']) ?></option><?php endforeach; ?></select></label>
            <label>Admission Year<input required type="number" name="admission_year" value="2026"></label>
            <label>Password<input required type="password" name="password"></label>
        </div>
        <button class="button button-primary">Save Student</button>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Student Directory</h2><input class="table-search" placeholder="Search"></div>
        <table data-filterable>
            <thead><tr><th>USN</th><th>Name</th><th>Department</th><th>Semester</th><th>Email</th></tr></thead>
            <tbody><?php foreach ($students as $s): ?><tr><td><?= e($s['usn']) ?></td><td><?= e($s['name']) ?></td><td><?= e($s['department']) ?></td><td><?= e($s['semester']) ?></td><td><?= e($s['email']) ?></td></tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


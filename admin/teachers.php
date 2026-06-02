<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query(
        'INSERT INTO teachers (college_id, department_id, name, email, phone, employee_code, password_hash)
         VALUES (1, :department_id, :name, :email, :phone, :employee_code, :password_hash)',
        [
            'department_id' => (int) $_POST['department_id'],
            'name' => trim((string) $_POST['name']),
            'email' => trim((string) $_POST['email']),
            'phone' => trim((string) $_POST['phone']),
            'employee_code' => trim((string) $_POST['employee_code']),
            'password_hash' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT),
        ]
    );
    audit('teacher_created', 'teacher');
    $message = 'Teacher added successfully.';
}
$teachers = all_rows('SELECT t.*, d.name AS department FROM teachers t JOIN departments d ON d.id = t.department_id ORDER BY t.created_at DESC LIMIT 50');
$departments = all_rows('SELECT id, name FROM departments ORDER BY name');
$title = 'Manage Teachers';
$pageHeading = 'Teachers';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="form-grid">
    <form method="post" class="panel stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <h2>Add Teacher</h2>
        <label>Name<input required name="name"></label>
        <label>Email<input required type="email" name="email"></label>
        <label>Phone<input required name="phone"></label>
        <label>Employee Code<input required name="employee_code"></label>
        <label>Department<select name="department_id"><?php foreach ($departments as $d): ?><option value="<?= e($d['id']) ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></label>
        <label>Password<input required type="password" name="password"></label>
        <button class="button button-primary">Save Teacher</button>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Teacher Directory</h2><input class="table-search" placeholder="Search"></div>
        <table data-filterable>
            <thead><tr><th>Code</th><th>Name</th><th>Department</th><th>Email</th><th>Phone</th></tr></thead>
            <tbody><?php foreach ($teachers as $t): ?><tr><td><?= e($t['employee_code']) ?></td><td><?= e($t['name']) ?></td><td><?= e($t['department']) ?></td><td><?= e($t['email']) ?></td><td><?= e($t['phone']) ?></td></tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


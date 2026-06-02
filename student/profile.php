<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
$student = one('SELECT * FROM students WHERE id=:id', ['id' => (int) current_user()['id']]);
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    query('UPDATE students SET phone=:phone WHERE id=:id', ['phone' => trim((string) $_POST['phone']), 'id' => (int) current_user()['id']]);
    $message = 'Profile updated.';
}
$title = 'Profile';
$pageHeading = 'Profile';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<section class="panel profile-panel">
    <div class="avatar large"><?= e(strtoupper(substr($student['name'], 0, 1))) ?></div>
    <form method="post" class="stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Name<input value="<?= e($student['name']) ?>" disabled></label>
        <label>Email<input value="<?= e($student['email']) ?>" disabled></label>
        <label>Phone<input name="phone" value="<?= e($student['phone']) ?>"></label>
        <label>Profile Photo<input type="file" name="photo" disabled></label>
        <button class="button button-primary">Update Profile</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


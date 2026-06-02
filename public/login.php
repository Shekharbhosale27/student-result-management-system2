<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$role = $_GET['role'] ?? 'student';
$allowed = ['admin', 'teacher', 'student'];
$role = in_array($role, $allowed, true) ? $role : 'student';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $role = $_POST['role'] ?? $role;
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (attempt_password_login($role, $email, $password)) {
        redirect('../' . $role . '/dashboard.php');
    }
    $error = 'Invalid credentials or inactive account.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(ucfirst($role)) ?> Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>
<body class="auth-page">
    <section class="auth-card">
        <a class="brand" href="index.php"><span class="brand-mark">A</span><span><strong>Aster SRMS</strong><small><?= e(ucfirst($role)) ?> Login</small></span></a>
        <div class="role-tabs">
            <?php foreach ($allowed as $item): ?>
                <a class="<?= $role === $item ? 'active' : '' ?>" href="login.php?role=<?= e($item) ?>"><?= e(ucfirst($item)) ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="role" value="<?= e($role) ?>">
            <label>Email <input required type="email" name="email" placeholder="<?= e($role) ?>@aster.edu"></label>
            <label>Password <input required type="password" name="password" placeholder="Enter password"></label>
            <button class="button button-primary" type="submit">Sign in securely</button>
        </form>
        <?php if ($role === 'student'): ?>
            <div class="divider">or</div>
            <form class="stack" method="post" action="request-otp.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>Email or phone OTP <input required name="identity" placeholder="student@email.edu or 9876543210"></label>
                <button class="button button-secondary" type="submit">Send OTP</button>
            </form>
        <?php endif; ?>
        <p class="muted">Demo password for seeded users: <strong>password</strong></p>
    </section>
</body>
</html>

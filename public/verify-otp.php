<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../services/OtpService.php';

$error = '';
$identity = $_SESSION['otp_identity'] ?? '';
$type = $_SESSION['otp_type'] ?? 'email';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $otp = trim((string) ($_POST['otp'] ?? ''));
    if ((new OtpService())->verify((string) $identity, (string) $type, $otp)) {
        $field = $type === 'email' ? 'email' : 'phone';
        $student = one('SELECT * FROM students WHERE ' . $field . ' = :identity LIMIT 1', ['identity' => $identity]);
        if ($student) {
            login_user('student', $student);
            audit('otp_login_success');
            redirect('../student/dashboard.php');
        }
    }
    $error = 'Invalid or expired OTP.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify OTP</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <section class="auth-card">
        <a class="brand" href="index.php"><span class="brand-mark">A</span><span><strong>Aster SRMS</strong><small>OTP Verification</small></span></a>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Enter OTP sent to <?= e((string) $identity) ?><input required name="otp" inputmode="numeric" maxlength="6"></label>
            <button class="button button-primary" type="submit">Verify and continue</button>
        </form>
    </section>
</body>
</html>


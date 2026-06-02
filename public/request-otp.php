<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../services/OtpService.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php?role=student');
}

verify_csrf();
$identity = trim((string) ($_POST['identity'] ?? ''));
$type = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

$student = one(
    'SELECT id FROM students WHERE ' . ($type === 'email' ? 'email' : 'phone') . ' = :identity AND is_active = 1 LIMIT 1',
    ['identity' => $identity]
);

if ($student) {
    (new OtpService())->createAndSend($identity, $type);
}

$_SESSION['otp_identity'] = $identity;
$_SESSION['otp_type'] = $type;
redirect('verify-otp.php');


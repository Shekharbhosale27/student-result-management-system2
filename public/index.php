<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aster SRMS - Student Result Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>
<body class="public-page">
    <nav class="public-nav">
        <a class="brand" href="index.php"><span class="brand-mark">A</span><span><strong>Aster SRMS</strong><small>Result ERP</small></span></a>
        <div class="public-actions">
            <a href="student-result.php">Search Result</a>
            <a class="button button-primary" href="login.php?role=student">Student Login</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">Modern college ERP</p>
            <h1>A secure result management system for real academic workflows.</h1>
            <p>Manage students, teachers, subjects, attendance, internal marks, final exams, analytics, PDFs, Excel exports, OTP login, and notifications from one responsive portal.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="login.php?role=admin">Admin Panel</a>
                <a class="button button-secondary" href="login.php?role=teacher">Teacher Panel</a>
                <a class="button button-ghost" href="student-result.php">Find by USN</a>
            </div>
        </div>
        <div class="result-preview">
            <div class="preview-header">
                <span>AST21CS001</span>
                <strong>Semester 5</strong>
            </div>
            <div class="score-ring"><span>8.7</span><small>CGPA</small></div>
            <div class="mini-bars">
                <span style="height:72%"></span><span style="height:86%"></span><span style="height:64%"></span><span style="height:92%"></span><span style="height:80%"></span>
            </div>
        </div>
    </section>

    <section class="feature-grid">
        <article><strong>Role dashboards</strong><span>Admin, teacher, and student panels with clean sidebar navigation.</span></article>
        <article><strong>Secure access</strong><span>Password hashing, OTP login, CSRF checks, and role-based sessions.</span></article>
        <article><strong>Analytics</strong><span>Rank lists, toppers, performance prediction, attendance, and charts.</span></article>
        <article><strong>Integrations</strong><span>PHPMailer, Twilio or Fast2SMS, PDF report flow, and Excel export-ready APIs.</span></article>
    </section>
</body>
</html>


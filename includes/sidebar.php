<?php
$role = $user['role'] ?? 'guest';
$nav = [
    'admin' => [
        ['Dashboard', '../admin/dashboard.php', 'grid'],
        ['Students', '../admin/students.php', 'users'],
        ['Teachers', '../admin/teachers.php', 'briefcase'],
        ['Subjects', '../admin/subjects.php', 'book'],
        ['Results', '../admin/results.php', 'chart'],
        ['Analytics', '../admin/analytics.php', 'pulse'],
    ],
    'teacher' => [
        ['Dashboard', '../teacher/dashboard.php', 'grid'],
        ['Marks', '../teacher/marks.php', 'edit'],
        ['Attendance', '../teacher/attendance.php', 'calendar'],
    ],
    'student' => [
        ['Dashboard', '../student/dashboard.php', 'grid'],
        ['Profile', '../student/profile.php', 'user'],
    ],
];
?>
<aside class="sidebar">
    <a class="brand" href="../public/index.php">
        <span class="brand-mark">A</span>
        <span><strong>Aster SRMS</strong><small>College ERP</small></span>
    </a>
    <nav>
        <?php foreach (($nav[$role] ?? []) as $item): ?>
            <a href="<?= e($item[1]) ?>" class="nav-link">
                <span class="icon" data-icon="<?= e($item[2]) ?>"></span><?= e($item[0]) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <button class="icon-button" data-theme-toggle title="Toggle dark mode">DM</button>
        <a class="button button-ghost" href="../public/logout.php">Logout</a>
    </div>
</aside>
<main class="main">
    <header class="topbar">
        <button class="icon-button menu-toggle" data-menu-toggle title="Menu">Menu</button>
        <div>
            <p class="eyebrow"><?= e(ucfirst($role)) ?> Panel</p>
            <h1><?= e($pageHeading ?? 'Dashboard') ?></h1>
        </div>
        <div class="profile-chip">
            <span><?= e($user['name'] ?? 'Guest') ?></span>
            <span class="avatar"><?= e(strtoupper(substr($user['name'] ?? 'G', 0, 1))) ?></span>
        </div>
    </header>

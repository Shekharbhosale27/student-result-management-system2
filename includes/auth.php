<?php
declare(strict_types=1);

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function login_user(string $role, array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'role' => $role,
        'name' => $user['name'],
        'email' => $user['email'] ?? null,
        'college_id' => (int) ($user['college_id'] ?? 1),
    ];
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_role(string $role): void
{
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        redirect('../public/login.php?role=' . urlencode($role));
    }
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function attempt_password_login(string $role, string $email, string $password): bool
{
    $tables = [
        'admin' => 'admin_users',
        'teacher' => 'teachers',
        'student' => 'students',
    ];
    if (!isset($tables[$role])) {
        return false;
    }

    $user = one('SELECT * FROM ' . $tables[$role] . ' WHERE email = :email AND is_active = 1 LIMIT 1', ['email' => $email]);
    if (!$user || !password_verify($password, $user['password_hash'] ?? '')) {
        return false;
    }

    login_user($role, $user);
    audit('login_success');
    return true;
}


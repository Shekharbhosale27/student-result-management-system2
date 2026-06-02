<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid security token.');
    }
}

function grade_from_percentage(float $percentage): string
{
    return match (true) {
        $percentage >= 90 => 'A+',
        $percentage >= 80 => 'A',
        $percentage >= 70 => 'B+',
        $percentage >= 60 => 'B',
        $percentage >= 50 => 'C',
        $percentage >= 40 => 'D',
        default => 'F',
    };
}

function predict_performance(float $average, float $attendance): array
{
    $score = ($average * 0.72) + ($attendance * 0.28);
    return [
        'score' => round($score, 1),
        'risk' => $score < 50 ? 'High risk' : ($score < 70 ? 'Needs support' : 'On track'),
        'message' => $score < 70
            ? 'Schedule mentoring and improve weekly practice.'
            : 'Performance trend is healthy for the next examination.',
    ];
}

function audit(string $action, ?string $entityType = null, ?int $entityId = null, array $details = []): void
{
    $user = $_SESSION['user'] ?? [];
    query(
        'INSERT INTO audit_logs (college_id, actor_role, actor_id, action, entity_type, entity_id, ip_address, user_agent, details)
         VALUES (:college_id, :role, :actor_id, :action, :entity_type, :entity_id, :ip, :agent, :details)',
        [
            'college_id' => $user['college_id'] ?? null,
            'role' => $user['role'] ?? 'guest',
            'actor_id' => $user['id'] ?? null,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'details' => json_encode($details, JSON_THROW_ON_ERROR),
        ]
    );
}


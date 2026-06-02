<?php
declare(strict_types=1);

function env_value(string $key, mixed $default = ''): mixed
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return $value === false || $value === null || $value === '' ? $default : $value;
}

$mysqlUrl = (string) env_value('MYSQL_URL', env_value('DATABASE_URL', ''));
$mysql = $mysqlUrl !== '' ? parse_url($mysqlUrl) : [];
$mysqlPath = isset($mysql['path']) ? ltrim((string) $mysql['path'], '/') : '';

define('APP_NAME', (string) env_value('APP_NAME', 'Aster SRMS'));
define('APP_ENV', (string) env_value('APP_ENV', 'production'));
define('BASE_URL', (string) env_value('BASE_URL', ''));

define('DB_HOST', (string) env_value('DB_HOST', env_value('MYSQL_HOST', env_value('MYSQLHOST', $mysql['host'] ?? '127.0.0.1'))));
define('DB_PORT', (int) env_value('DB_PORT', env_value('MYSQL_PORT', env_value('MYSQLPORT', $mysql['port'] ?? 3306))));
define('DB_NAME', (string) env_value('DB_NAME', env_value('MYSQL_DATABASE', env_value('MYSQLDATABASE', $mysqlPath !== '' ? $mysqlPath : 'srms'))));
define('DB_USER', (string) env_value('DB_USER', env_value('MYSQL_USER', env_value('MYSQLUSER', $mysql['user'] ?? 'root'))));
define('DB_PASS', (string) env_value('DB_PASS', env_value('MYSQL_PASSWORD', env_value('MYSQLPASSWORD', isset($mysql['pass']) ? rawurldecode((string) $mysql['pass']) : ''))));

define('OTP_EXPIRY_MINUTES', (int) env_value('OTP_EXPIRY_MINUTES', 10));
define('OTP_MAX_ATTEMPTS', (int) env_value('OTP_MAX_ATTEMPTS', 5));

define('TWILIO_ACCOUNT_SID', (string) env_value('TWILIO_ACCOUNT_SID', ''));
define('TWILIO_AUTH_TOKEN', (string) env_value('TWILIO_AUTH_TOKEN', ''));
define('TWILIO_FROM', (string) env_value('TWILIO_FROM', ''));
define('FAST2SMS_API_KEY', (string) env_value('FAST2SMS_API_KEY', ''));

define('MAIL_HOST', (string) env_value('MAIL_HOST', 'smtp.example.com'));
define('MAIL_USERNAME', (string) env_value('MAIL_USERNAME', ''));
define('MAIL_PASSWORD', (string) env_value('MAIL_PASSWORD', ''));
define('MAIL_PORT', (int) env_value('MAIL_PORT', 587));
define('MAIL_FROM', (string) env_value('MAIL_FROM', 'no-reply@aster.edu'));
define('MAIL_FROM_NAME', (string) env_value('MAIL_FROM_NAME', 'Aster Results Office'));

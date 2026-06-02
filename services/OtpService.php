<?php
declare(strict_types=1);

require_once __DIR__ . '/MailerService.php';
require_once __DIR__ . '/SmsService.php';

final class OtpService
{
    public function createAndSend(string $identity, string $type): void
    {
        $otp = (string) random_int(100000, 999999);
        query(
            'INSERT INTO otp_verification (identity_value, identity_type, otp_hash, expires_at)
             VALUES (:identity, :type, :hash, DATE_ADD(NOW(), INTERVAL ' . OTP_EXPIRY_MINUTES . ' MINUTE))',
            [
                'identity' => $identity,
                'type' => $type,
                'hash' => password_hash($otp, PASSWORD_DEFAULT),
            ]
        );

        if ($type === 'email') {
            (new MailerService())->send($identity, 'Your result portal OTP', '<p>Your login OTP is <strong>' . e($otp) . '</strong>. It expires in ' . OTP_EXPIRY_MINUTES . ' minutes.</p>');
            return;
        }

        (new SmsService())->send($identity, 'Your SRMS login OTP is ' . $otp . '. Valid for ' . OTP_EXPIRY_MINUTES . ' minutes.');
    }

    public function verify(string $identity, string $type, string $otp): bool
    {
        $row = one(
            'SELECT * FROM otp_verification
             WHERE identity_value = :identity AND identity_type = :type AND purpose = "student_login"
             AND verified_at IS NULL AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1',
            ['identity' => $identity, 'type' => $type]
        );

        if (!$row || (int) $row['attempts'] >= OTP_MAX_ATTEMPTS) {
            return false;
        }

        query('UPDATE otp_verification SET attempts = attempts + 1 WHERE id = :id', ['id' => $row['id']]);

        if (!password_verify($otp, $row['otp_hash'])) {
            return false;
        }

        query('UPDATE otp_verification SET verified_at = NOW() WHERE id = :id', ['id' => $row['id']]);
        return true;
    }
}


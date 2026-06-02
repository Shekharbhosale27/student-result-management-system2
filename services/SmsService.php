<?php
declare(strict_types=1);

final class SmsService
{
    public function send(string $phone, string $message): bool
    {
        if (TWILIO_ACCOUNT_SID !== '' && TWILIO_AUTH_TOKEN !== '' && TWILIO_FROM !== '') {
            return $this->sendViaTwilio($phone, $message);
        }

        if (FAST2SMS_API_KEY !== '') {
            return $this->sendViaFast2Sms($phone, $message);
        }

        error_log('SMS not configured. Message for ' . $phone . ': ' . $message);
        return true;
    }

    private function sendViaTwilio(string $phone, string $message): bool
    {
        $url = 'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode(TWILIO_ACCOUNT_SID) . '/Messages.json';
        $payload = http_build_query(['From' => TWILIO_FROM, 'To' => $phone, 'Body' => $message]);
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: Basic " . base64_encode(TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN) . "\r\nContent-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'ignore_errors' => true,
            ],
        ]);
        $response = file_get_contents($url, false, $context);
        return $response !== false;
    }

    private function sendViaFast2Sms(string $phone, string $message): bool
    {
        $url = 'https://www.fast2sms.com/dev/bulkV2?' . http_build_query([
            'authorization' => FAST2SMS_API_KEY,
            'route' => 'q',
            'message' => $message,
            'language' => 'english',
            'flash' => '0',
            'numbers' => $phone,
        ]);
        $response = file_get_contents($url);
        return $response !== false;
    }
}


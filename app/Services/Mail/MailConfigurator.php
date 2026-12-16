<?php

namespace App\Services\Mail;

use App\Services\Settings\SettingRepository;
use Illuminate\Support\Facades\Mail;

class MailConfigurator
{
    public function __construct(private SettingRepository $settings) {}

    public function apply(): bool
    {
        $mail = $this->settings->get('mail');
        $host = trim((string) ($mail['host'] ?? ''));
        $from = trim((string) ($mail['from_address'] ?? ''));

        if ($host === '' || $from === '') {
            return false;
        }

        $scheme = ($mail['encryption'] ?? 'tls') === 'ssl' ? 'smtps' : 'smtp';

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => (int) ($mail['port'] ?? 587),
            'mail.mailers.smtp.username' => ($mail['username'] ?? '') !== '' ? $mail['username'] : null,
            'mail.mailers.smtp.password' => ($mail['password'] ?? '') !== '' ? $mail['password'] : null,
            'mail.from.address' => $from,
            'mail.from.name' => ($mail['from_name'] ?? '') !== '' ? $mail['from_name'] : config('app.name'),
        ]);

        Mail::purge('smtp');

        return true;
    }
}

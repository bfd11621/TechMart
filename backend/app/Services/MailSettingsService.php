<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Mail;

class MailSettingsService
{
    /**
     * Apply SMTP + From settings from SystemSetting into the runtime mail config.
     * Falls back to existing .env / config values when DB keys are empty.
     */
    public static function applyFromDatabase(): void
    {
        $host = trim((string) SystemSetting::get('smtp_host', ''));
        $port = (int) SystemSetting::get('smtp_port', 0);
        $username = SystemSetting::get('smtp_username', null);
        $password = SystemSetting::get('smtp_password', null);
        $encryption = strtolower(trim((string) SystemSetting::get('smtp_encryption', '')));

        $mailerConfig = array_filter([
            'mail.mailers.smtp.host' => $host !== '' ? $host : null,
            'mail.mailers.smtp.port' => $port > 0 ? $port : null,
            'mail.mailers.smtp.username' => is_string($username) && $username !== '' ? $username : null,
            'mail.mailers.smtp.password' => is_string($password) && $password !== '' ? $password : null,
        ], static fn ($value) => $value !== null);

        // Laravel/Symfony use scheme (smtp vs smtps), not legacy encryption alone.
        // Stale MAIL_SCHEME=smtps from .env must be overridden or Outlook:587 uses ssl:// and fails.
        $resolvedPort = $port > 0 ? $port : (int) config('mail.mailers.smtp.port', 0);
        if ($encryption === 'none' || $encryption === 'null') {
            $mailerConfig['mail.mailers.smtp.encryption'] = null;
            $mailerConfig['mail.mailers.smtp.scheme'] = 'smtp';
        } elseif (in_array($encryption, ['ssl', 'smtps'], true) || $resolvedPort === 465) {
            $mailerConfig['mail.mailers.smtp.encryption'] = 'ssl';
            $mailerConfig['mail.mailers.smtp.scheme'] = 'smtps';
        } elseif (in_array($encryption, ['tls', 'starttls'], true) || $resolvedPort === 587) {
            $mailerConfig['mail.mailers.smtp.encryption'] = 'tls';
            $mailerConfig['mail.mailers.smtp.scheme'] = 'smtp';
        } elseif ($encryption !== '') {
            $mailerConfig['mail.mailers.smtp.encryption'] = $encryption;
            $mailerConfig['mail.mailers.smtp.scheme'] = 'smtp';
        } else {
            // Keep host/port from DB but clear a leftover smtps scheme when encryption is unset.
            $mailerConfig['mail.mailers.smtp.scheme'] = $resolvedPort === 465 ? 'smtps' : 'smtp';
        }

        if ($host !== '') {
            $mailerConfig['mail.default'] = 'smtp';
        }

        $fromAddress = self::fromAddress();
        $fromName = self::fromName();
        if ($fromAddress) {
            $mailerConfig['mail.from.address'] = $fromAddress;
        }
        if ($fromName) {
            $mailerConfig['mail.from.name'] = $fromName;
        }

        $mailerConfig['mail.mailers.smtp.timeout'] = 20;

        if (!empty($mailerConfig)) {
            config($mailerConfig);
            Mail::purge('smtp');
        }
    }

    public static function fromAddress(): string
    {
        $address = trim((string) SystemSetting::get('mail_from_address', ''));
        if ($address !== '' && filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return $address;
        }

        $companyEmail = trim((string) SystemSetting::get('company_email', ''));
        if ($companyEmail !== '' && filter_var($companyEmail, FILTER_VALIDATE_EMAIL)) {
            return $companyEmail;
        }

        return (string) config('mail.from.address', '');
    }

    public static function fromName(): string
    {
        $name = trim((string) SystemSetting::get('mail_from_name', ''));
        if ($name !== '') {
            return $name;
        }

        $company = trim((string) SystemSetting::get('company_name', ''));
        if ($company !== '') {
            return $company;
        }

        return (string) config('mail.from.name', 'iRACK IT Solution');
    }

    /**
     * @return list<string>
     */
    public static function notificationRecipients(): array
    {
        $recipients = SystemSetting::get('rfq_recipients', []);
        if (is_string($recipients)) {
            $recipients = preg_split('/[,;]+/', $recipients) ?: [];
        }
        if (!is_array($recipients)) {
            $recipients = [];
        }

        $emails = array_values(array_unique(array_filter(array_map(
            static fn ($email) => trim((string) $email),
            $recipients
        ), static fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))));

        if (!empty($emails)) {
            return $emails;
        }

        $fallback = self::fromAddress();
        return $fallback !== '' ? [$fallback] : [];
    }
}

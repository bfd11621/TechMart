<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>iRACK — Registration Confirmation</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F6FA; color: #172033; margin: 0; padding: 24px;">
    @php
        $isRegistration = $inquiry->type === 'registration';
        $companyName = \App\Models\SystemSetting::get('company_name', 'iRACK IT Solution') ?: 'iRACK IT Solution';
        $companyPhone = \App\Models\SystemSetting::get('company_phone', '') ?: '';
        $companyEmail = \App\Services\MailSettingsService::fromAddress();
    @endphp
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1px solid #E2E8F0;">
        <tr>
            <td style="background-color: #042562; padding: 28px;">
                <h1 style="color: #FFFFFF; font-size: 22px; margin: 0; font-weight: 800;">iRACK TECH-MART</h1>
                <p style="color: #93C5FD; font-size: 12px; margin: 4px 0 0; text-transform: uppercase; letter-spacing: 1px;">
                    {{ $isRegistration ? 'Company registration confirmation' : 'Inquiry acknowledgment' }}
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                <p style="font-size: 14px; margin-top: 0; color: #172033;">
                    Dear <strong>{{ $inquiry->name }}</strong>,
                </p>
                <p style="font-size: 13px; line-height: 1.6; color: #475569;">
                    @if($isRegistration)
                        Thank you for registering your company with {{ $companyName }}. Your registration has been received successfully.
                    @else
                        Thank you for contacting {{ $companyName }}. Your message has been received successfully.
                    @endif
                </p>

                <div style="background-color: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 8px; padding: 16px; text-align: center; margin: 20px 0;">
                    <span style="font-size: 11px; font-weight: 700; color: #166534; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 4px;">Reference</span>
                    <strong style="font-size: 20px; font-family: monospace; color: #042562;">{{ $reference }}</strong>
                </div>

                @if($inquiry->company)
                    <p style="font-size: 13px; color: #475569;">
                        Company on file: <strong style="color: #042562;">{{ $inquiry->company }}</strong>
                    </p>
                @endif

                <div style="background-color: #EFF6FF; border-radius: 8px; padding: 14px 18px; margin: 20px 0; font-size: 12px; color: #1E40AF; line-height: 1.5;">
                    <strong>Next steps:</strong><br />
                    Our sales desk will review your details and follow up shortly. Please keep this reference for your records.
                </div>

                <p style="font-size: 12px; color: #64748B; margin-bottom: 0;">
                    Need help? Contact us
                    @if($companyPhone)
                        at <strong style="color: #042562;">{{ $companyPhone }}</strong>
                    @endif
                    @if($companyEmail)
                        or <a href="mailto:{{ $companyEmail }}" style="color: #1865C0;">{{ $companyEmail }}</a>
                    @endif
                    quoting <strong>{{ $reference }}</strong>.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #F8FAFC; padding: 20px; text-align: center; font-size: 11px; color: #94A3B8; border-top: 1px solid #E2E8F0;">
                {{ $companyName }} • © {{ date('Y') }} All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>

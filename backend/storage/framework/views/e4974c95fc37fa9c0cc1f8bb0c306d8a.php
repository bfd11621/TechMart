<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>iRACK — Registration Confirmation</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F6FA; color: #172033; margin: 0; padding: 24px;">
    <?php
        $isRegistration = $inquiry->type === 'registration';
        $companyName = \App\Models\SystemSetting::get('company_name', 'iRACK IT Solution') ?: 'iRACK IT Solution';
        $companyPhone = \App\Models\SystemSetting::get('company_phone', '') ?: '';
        $companyEmail = \App\Services\MailSettingsService::fromAddress();
    ?>
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1px solid #E2E8F0;">
        <tr>
            <td style="background-color: #042562; padding: 28px;">
                <h1 style="color: #FFFFFF; font-size: 22px; margin: 0; font-weight: 800;">iRACK TECH-MART</h1>
                <p style="color: #93C5FD; font-size: 12px; margin: 4px 0 0; text-transform: uppercase; letter-spacing: 1px;">
                    <?php echo e($isRegistration ? 'Company registration confirmation' : 'Inquiry acknowledgment'); ?>

                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                <p style="font-size: 14px; margin-top: 0; color: #172033;">
                    Dear <strong><?php echo e($inquiry->name); ?></strong>,
                </p>
                <p style="font-size: 13px; line-height: 1.6; color: #475569;">
                    <?php if($isRegistration): ?>
                        Thank you for registering your company with <?php echo e($companyName); ?>. Your registration has been received successfully.
                    <?php else: ?>
                        Thank you for contacting <?php echo e($companyName); ?>. Your message has been received successfully.
                    <?php endif; ?>
                </p>

                <div style="background-color: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 8px; padding: 16px; text-align: center; margin: 20px 0;">
                    <span style="font-size: 11px; font-weight: 700; color: #166534; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 4px;">Reference</span>
                    <strong style="font-size: 20px; font-family: monospace; color: #042562;"><?php echo e($reference); ?></strong>
                </div>

                <?php if($inquiry->company): ?>
                    <p style="font-size: 13px; color: #475569;">
                        Company on file: <strong style="color: #042562;"><?php echo e($inquiry->company); ?></strong>
                    </p>
                <?php endif; ?>

                <div style="background-color: #EFF6FF; border-radius: 8px; padding: 14px 18px; margin: 20px 0; font-size: 12px; color: #1E40AF; line-height: 1.5;">
                    <strong>Next steps:</strong><br />
                    Our sales desk will review your details and follow up shortly. Please keep this reference for your records.
                </div>

                <p style="font-size: 12px; color: #64748B; margin-bottom: 0;">
                    Need help? Contact us
                    <?php if($companyPhone): ?>
                        at <strong style="color: #042562;"><?php echo e($companyPhone); ?></strong>
                    <?php endif; ?>
                    <?php if($companyEmail): ?>
                        or <a href="mailto:<?php echo e($companyEmail); ?>" style="color: #1865C0;"><?php echo e($companyEmail); ?></a>
                    <?php endif; ?>
                    quoting <strong><?php echo e($reference); ?></strong>.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #F8FAFC; padding: 20px; text-align: center; font-size: 11px; color: #94A3B8; border-top: 1px solid #E2E8F0;">
                <?php echo e($companyName); ?> • © <?php echo e(date('Y')); ?> All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\TechMart\backend\resources\views/emails/customer_inquiry_confirmation.blade.php ENDPATH**/ ?>
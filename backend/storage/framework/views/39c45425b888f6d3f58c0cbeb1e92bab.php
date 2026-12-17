<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>iRACK — New <?php echo e($inquiry->type === 'registration' ? 'Registration' : 'Inquiry'); ?></title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F6FA; color: #172033; margin: 0; padding: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1px solid #E2E8F0;">
        <tr>
            <td style="background-color: #042562; padding: 28px;">
                <h1 style="color: #FFFFFF; font-size: 22px; margin: 0; font-weight: 800;">iRACK TECH-MART</h1>
                <p style="color: #93C5FD; font-size: 12px; margin: 4px 0 0; text-transform: uppercase; letter-spacing: 1px;">
                    <?php echo e($inquiry->type === 'registration' ? 'New company registration' : 'New contact inquiry'); ?>

                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                <div style="background-color: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 8px; padding: 14px; margin-bottom: 20px;">
                    <span style="font-size: 11px; font-weight: 700; color: #1E40AF; text-transform: uppercase; letter-spacing: 1px;">Reference</span>
                    <strong style="display: block; font-size: 18px; font-family: monospace; color: #042562; margin-top: 4px;"><?php echo e($reference); ?></strong>
                </div>

                <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
                    <tr>
                        <td style="color: #64748B; padding: 4px 0; width: 120px;">Name</td>
                        <td style="font-weight: 600; color: #042562;"><?php echo e($inquiry->name); ?></td>
                    </tr>
                    <tr>
                        <td style="color: #64748B; padding: 4px 0;">Email</td>
                        <td><a href="mailto:<?php echo e($inquiry->email); ?>" style="color: #1865C0;"><?php echo e($inquiry->email); ?></a></td>
                    </tr>
                    <tr>
                        <td style="color: #64748B; padding: 4px 0;">Phone</td>
                        <td><?php echo e($inquiry->phone ?: '—'); ?></td>
                    </tr>
                    <tr>
                        <td style="color: #64748B; padding: 4px 0;">Company</td>
                        <td style="font-weight: 600;"><?php echo e($inquiry->company ?: '—'); ?></td>
                    </tr>
                    <tr>
                        <td style="color: #64748B; padding: 4px 0;">Subject</td>
                        <td><?php echo e($inquiry->subject); ?></td>
                    </tr>
                </table>

                <h3 style="color: #042562; font-size: 14px; margin: 24px 0 8px; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px;">Message</h3>
                <p style="font-size: 13px; line-height: 1.6; color: #475569; white-space: pre-line; margin: 0;"><?php echo e($inquiry->message); ?></p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #F8FAFC; padding: 16px; text-align: center; font-size: 11px; color: #94A3B8; border-top: 1px solid #E2E8F0;">
                Review in Admin → Registered Companies
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\TechMart\backend\resources\views/emails/admin_inquiry_notification.blade.php ENDPATH**/ ?>
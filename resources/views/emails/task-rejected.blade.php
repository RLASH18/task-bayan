<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Task Submission Update</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #0f172a; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 32px; border-radius: 16px; border: 1px solid #e2e8f0;">
        <h2 style="color: #dc2626; margin-top: 0;">Task Submission Update</h2>
        <p>Hi {{ $task->customer->name }},</p>
        <p>Thank you for posting on TaskBayan. Our AI content moderation reviewed your task
            <strong>"{{ $task->title }}"</strong> and flagged it as requiring revision before publication.
        </p>

        <div
            style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 16px; margin: 20px 0; border-radius: 8px;">
            <p style="margin: 0; font-weight: bold; color: #991b1b;">Reason for Rejection:</p>
            <p style="margin: 4px 0 0 0; color: #7f1d1d;">
                {{ $reason }}
            </p>
        </div>

        <p>You can edit and resubmit your task brief at any time from your Customer Dashboard.</p>

        <p style="margin-top: 30px; color: #64748b; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 16px;">
            Thank you for choosing TaskBayan Philippines!
        </p>
    </div>
</body>

</html>

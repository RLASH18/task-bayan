<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Task Approved</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #0f172a; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 32px; border-radius: 16px; border: 1px solid #e2e8f0;">
        <h2 style="color: #059669; margin-top: 0;">🎉 Your Task is Live!</h2>
        <p>Hi {{ $task->customer->name }},</p>
        <p>Great news! Your task <strong>"{{ $task->title }}"</strong> has successfully passed AI content moderation
            and is now published live on TaskBayan.</p>

        <div
            style="background-color: #ecfdf5; border-left: 4px solid #10b981; padding: 16px; margin: 20px 0; border-radius: 8px;">
            <p style="margin: 0; font-weight: bold; color: #047857;">Task Details:</p>
            <p style="margin: 4px 0 0 0; color: #065f46;">
                Budget: ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}<br>
                Duration: {{ $task->duration_days }} Days
            </p>
        </div>

        <p>Freelancers can now view and submit proposals for your task.</p>

        <p style="margin-top: 300px; color: #64748b; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 16px;">
            Thank you for choosing TaskBayan Philippines!
        </p>
    </div>
</body>

</html>

@extends('emails.layout')

@section('title', '🎉 Your Task is Live!')

@section('header', '🎉 Your Task is Live!')

@section('content')
    <p style="margin: 0 0 16px 0;">Hello <strong>{{ $task->client->name }}</strong>,</p>

    <p style="margin: 0 0 20px 0;">
        Great news! Your project <strong>"{{ $task->title }}"</strong> has successfully passed AI content moderation and is now published live on <strong>TaskBayan</strong>.
    </p>

    {{-- Highlight Box --}}
    <div style="background-color: #ecfdf5; border-left: 4px solid #10b981; padding: 18px 20px; margin: 24px 0; border-radius: 10px;">
        <p style="margin: 0 0 6px 0; font-weight: 700; color: #047857; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em;">
            Project Overview:
        </p>
        <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size: 14px; color: #065f46; line-height: 1.6;">
            <tr>
                <td style="padding: 2px 0;"><strong>Budget:</strong> ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;"><strong>Estimated Duration:</strong> {{ $task->duration_days }} {{ Str::plural('Day', $task->duration_days) }}</td>
            </tr>
        </table>
    </div>

    <p style="margin: 0 0 24px 0;">
        Qualified freelancers across the platform can now discover your posting and submit competitive proposals.
    </p>

    {{-- Primary CTA Button --}}
    <div style="text-align: center; margin: 32px 0;">
        <a href="{{ route('tasks.show', $task->id) }}" target="_blank"
           style="display: inline-block; background-color: #059669; color: #ffffff; font-weight: 700; font-size: 14px; text-decoration: none; padding: 13px 32px; border-radius: 10px; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25);">
            View Published Task &rarr;
        </a>
    </div>
@endsection

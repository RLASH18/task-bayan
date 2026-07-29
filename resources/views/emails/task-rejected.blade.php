@extends('emails.layout')

@section('title', 'Task Submission Update')

@section('header', 'Task Submission Update')

@section('content')
    <p style="margin: 0 0 16px 0;">Hello <strong>{{ $task->client->name }}</strong>,</p>

    <p style="margin: 0 0 20px 0;">
        Thank you for posting on <strong>TaskBayan</strong>. Our AI content moderation reviewed your project submission <strong>"{{ $task->title }}"</strong> and flagged it as requiring revision before it can be published.
    </p>

    {{-- Alert/Reason Box --}}
    <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 18px 20px; margin: 24px 0; border-radius: 10px;">
        <p style="margin: 0 0 6px 0; font-weight: 700; color: #991b1b; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em;">
            Reason for Revision:
        </p>
        <p style="margin: 0; color: #7f1d1d; font-size: 14px; line-height: 1.6;">
            {{ $reason }}
        </p>
    </div>

    <p style="margin: 0 0 24px 0;">
        You can easily review and update your project brief at any time from your Client Dashboard to get your task approved and published live.
    </p>

    {{-- Primary CTA Button --}}
    <div style="text-align: center; margin: 32px 0;">
        <a href="{{ route('client.tasks.index') }}" target="_blank"
           style="display: inline-block; background-color: #0f172a; color: #ffffff; font-weight: 700; font-size: 14px; text-decoration: none; padding: 13px 32px; border-radius: 10px; box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);">
            Manage Your Tasks &rarr;
        </a>
    </div>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
</head>
<body style="margin: 0; padding: 40px 16px; background-color: #f1f5f9; font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #334155;">

    {{-- Main Outer Wrapper --}}
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                {{-- Email Container Card --}}
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 580px; background-color: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; border-top: 5px solid #059669; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03); overflow: hidden;">
                    <tr>
                        <td style="padding: 40px 36px 36px 36px;">

                            {{-- Brand Logo --}}
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="padding-bottom: 24px;">
                                        <a href="{{ config('app.url') }}" target="_blank" style="text-decoration: none; display: inline-block;">
                                            <img src="{{ isset($message) ? $message->embed(public_path('img/task-bayan-no-bg-icon.png')) : asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan" width="60" height="60" style="width: 60px; height: 60px; display: block; border: 0; outline: none; margin: 0 auto;" />
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            {{-- Main Header Title --}}
                            @hasSection('header')
                                <h1 style="margin: 0 0 24px 0; font-size: 26px; font-weight: 800; color: #0f172a; text-align: center; tracking: -0.02em; line-height: 1.25;">
                                    @yield('header')
                                </h1>
                            @endif

                            {{-- Body Content --}}
                            <div style="font-size: 15px; line-height: 1.65; color: #334155;">
                                @yield('content')
                            </div>

                            {{-- Sign-off Section --}}
                            <div style="margin-top: 36px; padding-top: 24px; border-top: 1px solid #f1f5f9; font-size: 14px; color: #475569; line-height: 1.5;">
                                <p style="margin: 0 0 4px 0; font-weight: 600;">Best regards,</p>
                                <p style="margin: 0; font-weight: 700; color: #0f172a;">The TaskBayan Team</p>
                                <p style="margin: 4px 0 0 0; font-size: 13px; color: #059669;">
                                    <a href="{{ config('app.url') }}" target="_blank" style="color: #059669; text-decoration: underline; font-weight: 600;">{{ str_replace(['http://', 'https://'], '', config('app.url', 'taskbayan.ph')) }}</a>
                                </p>
                            </div>

                        </td>
                    </tr>
                </table>

                {{-- Footer Subtext --}}
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 580px; margin-top: 24px;">
                    <tr>
                        <td align="center" style="font-size: 12px; color: #94a3b8; line-height: 1.6;">
                            <p style="margin: 0;">TaskBayan Philippines &bull; Connecting Talent &amp; Opportunities</p>
                            <p style="margin: 4px 0 0 0;">
                                <a href="{{ config('app.url') }}" target="_blank" style="color: #64748b; text-decoration: underline;">Visit TaskBayan</a>
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>

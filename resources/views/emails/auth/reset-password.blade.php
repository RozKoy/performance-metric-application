<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('message.auth.mail.reset_password.subject', ['app' => $appName]) }}</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f4f5; font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#18181b;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        {{ __('message.auth.mail.reset_password.intro', ['app' => $appName]) }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f5;">
        <tr>
            <td align="center" style="padding:40px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border:1px solid #e4e4e7; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#18181b; padding:24px 32px;">
                            <span style="display:inline-block; width:32px; height:32px; line-height:32px; text-align:center; border-radius:8px; background-color:rgba(255,255,255,0.1); color:#fafafa; font-size:16px; font-weight:700;">PM</span>
                            <span style="margin-left:10px; color:#fafafa; font-size:14px; font-weight:600; vertical-align:middle;">{{ $appName }}</span>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 16px; font-size:22px; line-height:1.3; font-weight:600; color:#18181b;">
                                {{ __('message.auth.mail.reset_password.greeting', ['name' => $user->name]) }}
                            </h1>

                            <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#52525b;">
                                {{ __('message.auth.mail.reset_password.intro', ['app' => $appName]) }}
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 24px;">
                                <tr>
                                    <td style="border-radius:8px; background-color:#18181b;">
                                        <a href="{{ $url }}" style="display:inline-block; padding:12px 22px; color:#fafafa; font-size:14px; font-weight:600; text-decoration:none;">
                                            {{ __('message.auth.mail.reset_password.action') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px; font-size:13px; line-height:1.6; color:#52525b;">
                                {{ __('message.auth.mail.reset_password.expiry', ['minutes' => $expiresInMinutes]) }}
                            </p>

                            <p style="margin:0; font-size:13px; line-height:1.6; color:#52525b;">
                                {{ __('message.auth.mail.reset_password.ignore') }}
                            </p>

                            <hr style="margin:28px 0 20px; border:0; border-top:1px solid #e4e4e7;">

                            <p style="margin:0 0 8px; font-size:12px; line-height:1.6; color:#71717a;">
                                {{ __('message.auth.mail.reset_password.fallback') }}
                            </p>

                            <p style="margin:0; font-size:12px; line-height:1.6; word-break:break-all;">
                                <a href="{{ $url }}" style="color:#4f46e5; text-decoration:underline;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:18px 32px; background-color:#fafafa; border-top:1px solid #e4e4e7;">
                            <p style="margin:0; font-size:12px; color:#a1a1aa;">
                                &copy; {{ date('Y') }} {{ $appName }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>

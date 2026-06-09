<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>New Luminary Contact Message</title>
    </head>
    <body style="margin: 0; background: #fafaf9; color: #18181b; font-family: Arial, sans-serif;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background: #fafaf9; padding: 24px;">
            <tr>
                <td align="center">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 680px; background: #ffffff; border: 1px solid #e4e4e7;">
                        <tr>
                            <td style="background: #09090b; padding: 24px;">
                                <div style="height: 4px; width: 72px; background: #67e8f9;"></div>
                                <h1 style="margin: 18px 0 0; color: #ffffff; font-size: 24px; line-height: 1.25;">New Luminary contact message</h1>
                                <p style="margin: 8px 0 0; color: #d4d4d8; font-size: 14px;">A visitor submitted the public contact form.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 24px;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
                                    @foreach ([
                                        'Name' => $contactMessage->name,
                                        'Organization' => $contactMessage->organization ?: 'Not provided',
                                        'Email' => $contactMessage->email,
                                        'Phone' => $contactMessage->phone ?: 'Not provided',
                                        'Role' => $contactMessage->role ?: 'Not provided',
                                        'Subject' => $contactMessage->subject,
                                    ] as $label => $value)
                                        <tr>
                                            <td style="width: 150px; padding: 10px 0; border-bottom: 1px solid #e4e4e7; color: #71717a; font-size: 12px; font-weight: 700; text-transform: uppercase;">{{ $label }}</td>
                                            <td style="padding: 10px 0; border-bottom: 1px solid #e4e4e7; color: #18181b; font-size: 14px; font-weight: 700;">{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </table>

                                <h2 style="margin: 24px 0 8px; color: #18181b; font-size: 16px;">Message</h2>
                                <div style="background: #f5f5f4; border-left: 4px solid #fbbf24; padding: 16px; color: #3f3f46; font-size: 14px; line-height: 1.7;">
                                    {!! nl2br(e($contactMessage->message)) !!}
                                </div>

                                <p style="margin: 24px 0 0; color: #71717a; font-size: 12px; line-height: 1.6;">
                                    Submitted from {{ $contactMessage->ip_address ?: 'unknown IP' }} using {{ $contactMessage->user_agent ?: 'unknown user agent' }}.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>

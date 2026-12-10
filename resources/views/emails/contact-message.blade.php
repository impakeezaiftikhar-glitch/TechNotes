
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>New message from {{ $contactMessage->name }}</title>
</head>

<body style="margin:0; padding:0; background-color:#262626; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#111111; -webkit-text-size-adjust:100%;">

    <div style="display:none; max-height:0; overflow:hidden; opacity:0; font-size:1px; line-height:1px; color:#262626;">
        {{ $contactMessage->name }} sent you a message through the TechNotes contact form.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#262626;">
        <tr>
            <td align="center" style="padding:36px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:540px; background-color:#ffffff; border-radius:14px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding:40px 36px 28px;">
                            <img src="{{ $message->embed(public_path('images/blogs.png')) }}"
                                 alt="TechNotes"
                                 width="56" height="56"
                                 style="display:block; border:0; margin:0 auto 14px;">

                            <h1 style="margin:0 0 8px; font-size:26px; line-height:1.2; font-weight:700; letter-spacing:-0.4px; color:#111111;">
                                TechNotes
                            </h1>

                            <p style="margin:0; font-size:14px; color:#777777;">
                                You have a new contact message
                            </p>
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding:0 36px;">
                            <div style="height:1px; background-color:#eeeeee; width:100%;"></div>
                        </td>
                    </tr>

                    <!-- Name -->
                    <tr>
                        <td style="padding:26px 36px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background-color:#f9f9fa; border:1px solid #e5e5e5; border-radius:8px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 6px; font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:#888888;">
                                            NAME
                                        </p>
                                        <p style="margin:0; font-size:15px; font-weight:500; color:#111111; word-break:break-word;">
                                            {{ $contactMessage->name }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Email -->
                    <tr>
                        <td style="padding:14px 36px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background-color:#f9f9fa; border:1px solid #e5e5e5; border-radius:8px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 6px; font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:#888888;">
                                            EMAIL ADDRESS
                                        </p>
                                        <p style="margin:0; font-size:15px; font-weight:500; word-break:break-word;">
                                            <a href="mailto:{{ $contactMessage->email }}"
                                               style="color:#111111; text-decoration:none;">{{ $contactMessage->email }}</a>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding:14px 36px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background-color:#f9f9fa; border:1px solid #e5e5e5; border-left:3.5px solid #111111; border-radius:0;">
                                <tr>
                                    <td style="padding:18px 20px 24px;">
                                        <p style="margin:0 0 10px; font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:#888888;">
                                            MESSAGE
                                        </p>
                                        <p style="margin:0; font-size:15px; line-height:1.6; color:#222222; white-space:pre-wrap; word-break:break-word;">{{ $contactMessage->message }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Reply Button -->
                    <tr>
                        <td align="left" style="padding:26px 36px 36px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" style="background-color:#0d0d0d; border-radius:8px;">
                                        <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: Your message to TechNotes') }}"
                                           style="display:inline-block; padding:13px 26px; font-size:14px; font-weight:600; color:#ffffff; text-decoration:none;">
                                            Reply to {{ $contactMessage->name }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color:#fafafa; border-top:1px solid #eeeeee; padding:18px 20px;">
                            <p style="margin:0; font-size:12px; color:#888888;">
                                &copy; {{ date('Y') }} TechNotes. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>

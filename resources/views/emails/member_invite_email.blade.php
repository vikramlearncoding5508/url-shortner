<!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <title>Invitation</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:40px 10px;">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:6px; overflow:hidden;">

            <!-- Header -->
            <tr>
                <td style="background:#0d6efd; padding:20px; text-align:center; color:#ffffff;">
                    <h2 style="margin:0;">{{ config('app.name') }}</h2>
                </td>
            </tr>

            <!-- Body -->
            <tr>
                <td style="padding:30px;">
                    <p style="font-size:16px; color:#333;">
                        Hello <strong>{{ $name }}</strong>,
                    </p>

                    <p style="font-size:15px; color:#555;">
                        You have been invited to join our team on <strong>{{ config('app.name') }}</strong>.
                        Below are your login credentials to access the system.
                    </p>

                    <!-- Credentials Box -->
                    <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; background:#f8f9fa; border:1px solid #dee2e6; border-radius:4px;">
                        <tr>
                            <td style="padding:15px;">
                                <p style="margin:5px 0;"><strong>Email:</strong> {{ $email }}</p>
                                <p style="margin:5px 0;"><strong>Password:</strong> {{ $password }}</p>
                                <p style="margin:5px 0;"><strong>Role:</strong> {{ $role }}</p>
                            </td>
                        </tr>
                    </table>

                    <!-- Button -->
                    <div style="text-align:center; margin:30px 0;">
                        <a href="{{ $loginUrl }}"
                           style="background:#0d6efd; color:#ffffff; padding:12px 25px; text-decoration:none; border-radius:4px; font-size:15px;">
                            Login to Your Account
                        </a>
                    </div>

                    <p style="font-size:15px; color:#333; margin-top:30px;">
                        Regards,<br>
                        <strong>{{ config('app.name') }} Team</strong>
                    </p>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#777;">
                    © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </td>
            </tr>

        </table>
    </td>
</tr>

</table>

</body>
</html>

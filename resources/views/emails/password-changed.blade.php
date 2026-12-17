<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Password Changed - Finance Manager</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F2FAF2;
            font-family: Arial, Helvetica, sans-serif;
            color: #18251F;
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
        }

        @media only screen and (max-width: 600px) {
            .email-wrapper {
                width: 100% !important;
                padding: 15px 10px !important;
            }

            .email-container {
                width: 100% !important;
                max-width: 100% !important;
            }

            .email-content {
                padding: 25px 20px !important;
            }

            .email-header {
                padding: 22px 20px !important;
            }

            .email-footer {
                padding: 20px !important;
            }

            .heading {
                font-size: 21px !important;
            }
        }
    </style>
</head>

<body>
    <!-- Preheader -->
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        Your Finance Manager account password has been successfully changed.
    </div>

    <table role="presentation" width="100%" bgcolor="#F2FAF2">
        <tr>
            <td align="center" class="email-wrapper" style="padding:35px 15px;">

                <table
                    role="presentation"
                    width="560"
                    class="email-container"
                    bgcolor="#FFFFFF"
                    style="width:560px; max-width:560px; background:#FFFFFF; border:1px solid #E1EDE4;">

                    <!-- Header -->
                    <tr>
                        <td
                            class="email-header"
                            bgcolor="#143D32"
                            style="padding:28px 35px;">
                            <table role="presentation" width="100%">
                                <tr>
                                    <td>
                                        <table role="presentation">
                                            <tr>
                                                <td
                                                    width="38"
                                                    height="38"
                                                    align="center"
                                                    valign="middle"
                                                    bgcolor="#DDF3E8"
                                                    style="width:38px; height:38px; border-radius:9px; color:#143D32; font-size:19px; font-weight:bold;">
                                                    FM
                                                </td>
                                                <td style="padding-left:11px; color:#FFFFFF; font-size:19px; font-weight:bold;">
                                                    Finance Manager
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding-top:25px;">
                                        <h1
                                            class="heading"
                                            style="margin:0; color:#FFFFFF; font-size:25px; line-height:1.3; font-weight:bold;">
                                            Your password has been changed
                                        </h1>

                                        <p style="margin:8px 0 0; color:#DDF3E8; font-size:14px; line-height:1.6;">
                                            A security notification about your account.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Email content -->
                    <tr>
                        <td
                            class="email-content"
                            style="padding:32px 35px;">
                            <p style="margin:0 0 18px; color:#18251F; font-size:15px; line-height:1.7;">
                                Hi {{ $name ?? 'there' }},
                            </p>

                            <p style="margin:0 0 20px; color:#52675D; font-size:14px; line-height:1.8;">
                                This is to inform you that the password associated
                                with your Finance Manager account has been
                                successfully changed.
                            </p>

                            <!-- Change information -->
                            <table
                                role="presentation"
                                width="100%"
                                bgcolor="#F2FAF2"
                                style="background:#F2FAF2; border-left:3px solid #25856A;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <p style="margin:0 0 7px; color:#143D32; font-size:13px; font-weight:bold;">
                                            Password updated successfully
                                        </p>

                                        <p style="margin:0; color:#78857E; font-size:12px; line-height:1.6;">
                                            Date and time:
                                            <strong style="color:#52675D;">
                                                {{ $changedAt}}
                                            </strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Security instructions -->
                            <h2 style="margin:27px 0 10px; color:#143D32; font-size:17px; line-height:1.4;">
                                Didn't make this change?
                            </h2>

                            <p style="margin:0 0 15px; color:#52675D; font-size:14px; line-height:1.8;">
                                If you did not change your password, your account
                                may be at risk. Please reset your password
                                immediately by following these steps:
                            </p>

                            <table role="presentation" width="100%">
                                <tr>
                                    <td width="27" valign="top" style="padding:5px 0;">
                                        <span style="color:#25856A; font-size:14px; font-weight:bold;">1.</span>
                                    </td>
                                    <td style="padding:5px 0; color:#52675D; font-size:14px; line-height:1.6;">
                                        Open the Finance Manager application.
                                    </td>
                                </tr>

                                <tr>
                                    <td width="27" valign="top" style="padding:5px 0;">
                                        <span style="color:#25856A; font-size:14px; font-weight:bold;">2.</span>
                                    </td>
                                    <td style="padding:5px 0; color:#52675D; font-size:14px; line-height:1.6;">
                                        Go to the Login page.
                                    </td>
                                </tr>

                                <tr>
                                    <td width="27" valign="top" style="padding:5px 0;">
                                        <span style="color:#25856A; font-size:14px; font-weight:bold;">3.</span>
                                    </td>
                                    <td style="padding:5px 0; color:#52675D; font-size:14px; line-height:1.6;">
                                        Click on <strong>Forgot Password?</strong>
                                    </td>
                                </tr>

                                <tr>
                                    <td width="27" valign="top" style="padding:5px 0;">
                                        <span style="color:#25856A; font-size:14px; font-weight:bold;">4.</span>
                                    </td>
                                    <td style="padding:5px 0; color:#52675D; font-size:14px; line-height:1.6;">
                                        Enter your registered email address and
                                        follow the instructions to reset your password.
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:22px 0 0; color:#52675D; font-size:14px; line-height:1.8;">
                                If you made this change yourself, please ignore
                                this email. No further action is required.
                            </p>

                            <p style="margin:25px 0 0; color:#52675D; font-size:14px; line-height:1.7;">
                                Your account security is important to us.
                                Thank you for using Finance Manager.
                            </p>

                            <p style="margin:22px 0 0; color:#52675D; font-size:14px; line-height:1.7;">
                                Regards,<br>
                                <strong style="color:#143D32;">
                                    Finance Manager Team
                                </strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            class="email-footer"
                            bgcolor="#F2FAF2"
                            align="center"
                            style="padding:22px 30px; border-top:1px solid #E1EDE4;">
                            <p style="margin:0 0 7px; color:#78857E; font-size:12px; line-height:1.6;">
                                This is an automated security notification.
                                Please do not reply to this email.
                            </p>

                            <p style="margin:0; color:#9AA59E; font-size:11px; line-height:1.6;">
                                &copy; {{ date('Y') }} Finance Manager.
                                All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>
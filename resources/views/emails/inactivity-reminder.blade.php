<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>We Miss You - Finance Manager</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F2FAF2;
            font-family: Arial, Helvetica, sans-serif;
            color: #18251F;
        }

        table {
            border-collapse: collapse;
            border-spacing: 0;
        }

        @media only screen and (max-width: 600px) {
            .wrapper {
                padding: 15px 10px !important;
            }

            .container {
                width: 100% !important;
            }

            .header {
                padding: 25px 20px !important;
            }

            .content {
                padding: 25px 20px !important;
            }

            .footer {
                padding: 20px !important;
            }

            .heading {
                font-size: 23px !important;
            }
        }
    </style>
</head>

<body>
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        It's been a while since you last used Finance Manager. Come back and stay on top of your money.
    </div>

    <table role="presentation" width="100%" bgcolor="#F2FAF2">
        <tr>
            <td align="center" class="wrapper" style="padding:35px 15px;">

                <table
                    role="presentation"
                    width="560"
                    class="container"
                    bgcolor="#FFFFFF"
                    style="width:560px; max-width:560px; border:1px solid #E1EDE4;">

                    <!-- Header -->
                    <tr>
                        <td class="header" bgcolor="#143D32" style="padding:30px 35px;">

                            <table role="presentation">
                                <tr>
                                    <td
                                        width="38"
                                        height="38"
                                        align="center"
                                        valign="middle"
                                        bgcolor="#DDF3E8"
                                        style="width:38px; height:38px; border-radius:9px; color:#143D32; font-size:18px; font-weight:bold;">
                                        FM
                                    </td>

                                    <td style="padding-left:11px; color:#FFFFFF; font-size:19px; font-weight:bold;">
                                        Finance Manager
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:27px 0 8px; color:#A8E5C5; font-size:11px; font-weight:bold; letter-spacing:1.5px;">
                                A LITTLE HELLO FROM US
                            </p>

                            <h1 class="heading" style="margin:0; color:#FFFFFF; font-size:27px; line-height:1.35;">
                                We miss you, {{ $userName }}!
                            </h1>

                            <p style="margin:10px 0 0; color:#DDF3E8; font-size:14px; line-height:1.7;">
                                It's been a little quiet. Let's get back to managing your money together.
                            </p>

                        </td>
                    </tr>

                    <!-- Main content -->
                    <tr>
                        <td class="content" style="padding:32px 35px;">

                            <p style="margin:0 0 17px; color:#18251F; font-size:15px; line-height:1.7;">
                                Hi {{ $userName }},
                            </p>

                            <p style="margin:0 0 20px; color:#52675D; font-size:14px; line-height:1.9;">
                                We noticed you haven't visited Finance Manager in a while.
                                It's been <strong style="color:#143D32;">{{ $daysInactive }} days</strong>
                                since your last activity.
                            </p>

                            <p style="margin:0 0 22px; color:#52675D; font-size:14px; line-height:1.9;">
                                Keeping track of your finances doesn't have to be complicated.
                                A few minutes is all it takes to catch up on your spending
                                and keep your financial records organized.
                            </p>

                            <!-- Friendly reminder panel -->
                            <table
                                role="presentation"
                                width="100%"
                                bgcolor="#F2FAF2"
                                style="border:1px solid #E1EDE4;">
                                <tr>
                                    <td style="padding:20px;">

                                        <h2 style="margin:0 0 14px; color:#143D32; font-size:17px;">
                                            Here's what you can do
                                        </h2>

                                        <table role="presentation" width="100%">
                                            <tr>
                                                <td width="25" valign="top" style="padding:6px 0; color:#25856A; font-size:16px;">
                                                    &#10003;
                                                </td>
                                                <td style="padding:6px 0; color:#52675D; font-size:13px; line-height:1.6;">
                                                    Record your latest income and expenses.
                                                </td>
                                            </tr>

                                            <tr>
                                                <td width="25" valign="top" style="padding:6px 0; color:#25856A; font-size:16px;">
                                                    &#10003;
                                                </td>
                                                <td style="padding:6px 0; color:#52675D; font-size:13px; line-height:1.6;">
                                                    Check your budgets and upcoming payments.
                                                </td>
                                            </tr>

                                            <tr>
                                                <td width="25" valign="top" style="padding:6px 0; color:#25856A; font-size:16px;">
                                                    &#10003;
                                                </td>
                                                <td style="padding:6px 0; color:#52675D; font-size:13px; line-height:1.6;">
                                                    Review your reports and spending insights.
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            <p style="margin:23px 0 0; color:#52675D; font-size:14px; line-height:1.8;">
                                Your financial journey is yours to manage. We're just here
                                to make it a little easier.
                            </p>

                            <!-- App link -->


                            <p style="margin:25px 0 0; color:#52675D; font-size:14px; line-height:1.7;">
                                Take care and see you soon!
                                <br><br>
                                <strong style="color:#143D32;">Finance Manager Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="footer" align="center" bgcolor="#F2FAF2" style="padding:22px 30px; border-top:1px solid #E1EDE4;">

                            <p style="margin:0 0 7px; color:#78857E; font-size:12px; line-height:1.7;">
                                You're receiving this email because you have a Finance Manager account.
                            </p>

                            <p style="margin:0; color:#9AA59E; font-size:11px; line-height:1.7;">
                                &copy; {{ date('Y') }} Finance Manager. All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>
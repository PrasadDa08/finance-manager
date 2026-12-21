@php
$isOver = $status === 'over';

$percentage = $limit > 0
? ($spent / $limit) * 100
: 0;

$remaining = max($limit - $spent, 0);
$overAmount = max($spent - $limit, 0);

$progressWidth = min(max($percentage, 0), 100);
$progressColor = $isOver ? '#F5222D' : '#E5A94B';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Budget Alert - Finance Manager</title>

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
                padding: 24px 20px !important;
            }

            .content {
                padding: 25px 20px !important;
            }

            .footer {
                padding: 20px !important;
            }

            .heading {
                font-size: 22px !important;
            }
        }
    </style>
</head>

<body>
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        Your budget update for {{ $label }}.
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
                        <td class="header" bgcolor="#143D32" style="padding:28px 35px;">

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

                            <p style="margin:26px 0 7px; color:#A8E5C5; font-size:11px; font-weight:bold; letter-spacing:1.5px;">
                                BUDGET NOTIFICATION
                            </p>

                            <h1 class="heading" style="margin:0; color:#FFFFFF; font-size:25px; line-height:1.4;">
                                @if ($isOver)
                                Your budget limit has been exceeded
                                @else
                                You're nearing your budget limit
                                @endif
                            </h1>

                            <p style="margin:8px 0 0; color:#DDF3E8; font-size:14px; line-height:1.6;">
                                A quick update to help you stay on top of your spending.
                            </p>

                        </td>
                    </tr>

                    <!-- Main content -->
                    <tr>
                        <td class="content" style="padding:32px 35px;">

                            <p style="margin:0 0 16px; font-size:15px; color:#18251F;">
                                Hi {{ $userName }},
                            </p>

                            <p style="margin:0 0 24px; font-size:14px; color:#52675D; line-height:1.8;">
                                @if ($isOver)
                                You've spent more than your planned budget for
                                <strong style="color:#143D32;">{{ $label }}</strong>.
                                Here's your current budget summary.
                                @else
                                You've used 80% or more of your planned budget for
                                <strong style="color:#143D32;">{{ $label }}</strong>.
                                Keep an eye on your spending for the rest of the month.
                                @endif
                            </p>

                            <!-- Budget summary -->
                            <table
                                role="presentation"
                                width="100%"
                                bgcolor="#F2FAF2"
                                style="border:1px solid #E1EDE4;">
                                <tr>
                                    <td style="padding:20px;">

                                        <p style="margin:0 0 5px; color:#78857E; font-size:11px; font-weight:bold; letter-spacing:1px;">
                                            BUDGET SUMMARY
                                        </p>

                                        <h2 style="margin:0 0 20px; color:#143D32; font-size:19px;">
                                            {{ $label }}
                                        </h2>

                                        <table role="presentation" width="100%">
                                            <tr>
                                                <td style="font-size:12px; color:#52675D;">
                                                    Budget usage
                                                </td>
                                                <td align="right" style="font-size:12px; color:#143D32; font-weight:bold;">
                                                    {{ number_format($percentage, 1) }}%
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding-top:9px;">
                                                    <table role="presentation" width="100%" bgcolor="#DDE9DF" style="height:9px;">
                                                        <tr>
                                                            <td
                                                                width="{{ $progressWidth }}%"
                                                                bgcolor="{{ $progressColor }}"
                                                                style="height:9px; background-color :{{ $progressColor }};"></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>

                                        <table role="presentation" width="100%" style="margin-top:18px;">
                                            <tr>
                                                <td width="50%" style="padding:12px; background:#FFFFFF; border:1px solid #E1EDE4;">
                                                    <p style="margin:0 0 6px; color:#78857E; font-size:11px;">
                                                        Budget Limit
                                                    </p>
                                                    <p style="margin:0; color:#143D32; font-size:16px; font-weight:bold;">
                                                        ₹{{ number_format($limit, 2) }}
                                                    </p>
                                                </td>

                                                <td width="10"></td>

                                                <td width="50%" style="padding:12px; background:#FFFFFF; border:1px solid #E1EDE4;">
                                                    <p style="margin:0 0 6px; color:#78857E; font-size:11px;">
                                                        Amount Spent
                                                    </p>
                                                    <p style="margin:0; color:#143D32; font-size:16px; font-weight:bold;">
                                                        ₹{{ number_format($spent, 2) }}
                                                    </p>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3" height="10"></td>
                                            </tr>

                                            <tr>
                                                <td width="50%" style="padding:12px; background:#FFFFFF; border:1px solid #E1EDE4;">
                                                    <p style="margin:0 0 6px; color:#78857E; font-size:11px;">
                                                        Remaining
                                                    </p>
                                                    <p style="margin:0; color:#25856A; font-size:16px; font-weight:bold;">
                                                        ₹{{ number_format($remaining, 2) }}
                                                    </p>
                                                </td>

                                                <td width="10"></td>

                                                <td width="50%" style="padding:12px; background:#FFFFFF; border:1px solid #E1EDE4;">
                                                    <p style="margin:0 0 6px; color:#78857E; font-size:11px;">
                                                        {{ $isOver ? 'Over Budget' : 'Budget Used' }}
                                                    </p>
                                                    <p style="margin:0; color:{{ $isOver ? '#F5222D' : '#143D32' }}; font-size:16px; font-weight:bold;">
                                                        @if ($isOver)
                                                        ₹{{ number_format($overAmount, 2) }}
                                                        @else
                                                        {{ number_format($percentage, 1) }}%
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            <!-- Advice -->
                            @if ($isOver)
                            <h2 style="margin:27px 0 9px; color:#143D32; font-size:17px;">
                                What you can do next
                            </h2>

                            <p style="margin:0; color:#52675D; font-size:14px; line-height:1.8;">
                                Consider reviewing your recent expenses and adjusting your spending for the rest of the month. You can also revisit your budget and make changes in the app.
                            </p>
                            @else
                            <h2 style="margin:27px 0 9px; color:#143D32; font-size:17px;">
                                Keep your spending on track
                            </h2>

                            <p style="margin:0; color:#52675D; font-size:14px; line-height:1.8;">
                                You're getting close to your planned limit. A little extra attention to your expenses can help you stay within your budget for the rest of the month.
                            </p>
                            @endif

                            <p style="margin:22px 0 0; color:#52675D; font-size:14px; line-height:1.8;">
                                You can open Finance Manager anytime to review your budget and recent expenses.
                            </p>

                            <p style="margin:23px 0 0; color:#52675D; font-size:14px; line-height:1.7;">
                                Thanks for using Finance Manager.<br>
                                <strong style="color:#143D32;">Finance Manager Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="footer" align="center" bgcolor="#F2FAF2" style="padding:22px 30px; border-top:1px solid #E1EDE4;">

                            <p style="margin:0 0 7px; color:#78857E; font-size:12px; line-height:1.6;">
                                This is an automated budget notification from Finance Manager. Please do not reply to this email.
                            </p>

                            <p style="margin:0; color:#9AA59E; font-size:11px;">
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
@php
$totalIncome = (float) $income;
$totalExpense = (float) $expense;
$netAmount = (float) $net;

$totalActivity = $totalIncome + $totalExpense;

$incomePercentage = $totalActivity > 0
? ($totalIncome / $totalActivity) * 100
: 0;

$expensePercentage = $totalActivity > 0
? ($totalExpense / $totalActivity) * 100
: 0;

$netColor = $netAmount >= 0 ? '#25856A' : '#F5222D';

$period = \Carbon\Carbon::createFromFormat('Y-m', $period)->format('F Y');

@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Monthly Financial Summary - Finance Manager</title>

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

            .stat-cell {
                padding: 12px !important;
            }
        }
    </style>
</head>

<body>
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        Your {{ $period }} financial summary is ready. Take a look at your income, expenses and savings.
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
                                YOUR MONTHLY MONEY RECAP
                            </p>

                            <h1 class="heading" style="margin:0; color:#FFFFFF; font-size:27px; line-height:1.35;">
                                Your {{ $period }} summary is ready!
                            </h1>

                            <p style="margin:10px 0 0; color:#DDF3E8; font-size:14px; line-height:1.7;">
                                A look back at your money movements and spending this month.
                            </p>
                        </td>
                    </tr>

                    <!-- Main content -->
                    <tr>
                        <td class="content" style="padding:32px 35px;">

                            <p style="margin:0 0 17px; color:#18251F; font-size:15px; line-height:1.7;">
                                Hi {{ $userName }},
                            </p>

                            <p style="margin:0 0 23px; color:#52675D; font-size:14px; line-height:1.8;">
                                Your financial summary for <strong style="color:#143D32;">{{ $period }}</strong>
                                is here! Here's a quick overview of your income, expenses and overall financial position.
                            </p>

                            <!-- Summary heading -->
                            <p style="margin:0 0 12px; color:#143D32; font-size:13px; font-weight:bold; letter-spacing:0.5px;">
                                YOUR FINANCIAL OVERVIEW
                            </p>

                            <!-- Summary cards -->
                            <table role="presentation" width="100%">
                                <tr>
                                    <td width="50%" class="stat-cell" valign="top" bgcolor="#F2FAF2" style="padding:16px; border:1px solid #E1EDE4;">
                                        <p style="margin:0 0 8px; color:#78857E; font-size:12px;">
                                            Total Income
                                        </p>

                                        <p style="margin:0; color:#25856A; font-size:19px; font-weight:bold;">
                                            ₹{{ number_format($totalIncome, 2) }}
                                        </p>
                                    </td>

                                    <td width="10"></td>

                                    <td width="50%" class="stat-cell" valign="top" bgcolor="#FFF7F7" style="padding:16px; border:1px solid #F3E1E1;">
                                        <p style="margin:0 0 8px; color:#78857E; font-size:12px;">
                                            Total Expenses
                                        </p>

                                        <p style="margin:0; color:#D96868; font-size:19px; font-weight:bold;">
                                            ₹{{ number_format($totalExpense, 2) }}
                                        </p>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="3" height="12"></td>
                                </tr>

                                <tr>
                                    <td colspan="3" bgcolor="#143D32" style="padding:17px 18px;">
                                        <p style="margin:0 0 7px; color:#DDF3E8; font-size:12px;">
                                            Net Balance
                                        </p>

                                        <p style="margin:0; color:#FFFFFF; font-size:24px; font-weight:bold;">
                                            {{ $netAmount < 0 ? '-' : '' }}₹{{ number_format(abs($netAmount), 2) }}
                                        </p>

                                        <p style="margin:7px 0 0; color:#DDF3E8; font-size:11px;">
                                            {{ $netAmount >= 0 ? 'Your income was higher than your expenses.' : 'Your expenses were higher than your income.' }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Income and expense comparison -->
                            @if ($totalActivity > 0)
                            <h2 style="margin:27px 0 12px; color:#143D32; font-size:17px;">
                                Income vs Expenses
                            </h2>

                            <table role="presentation" width="100%">
                                <tr>
                                    <td style="padding-bottom:7px; color:#52675D; font-size:12px;">
                                        Income
                                    </td>
                                    <td align="right" style="padding-bottom:7px; color:#25856A; font-size:12px; font-weight:bold;">
                                        {{ number_format($incomePercentage, 1) }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" bgcolor="#DDE9DF" style="height:9px;">
                                        <table role="presentation" width="{{ $incomePercentage }}%" style="width:{{ $incomePercentage }}%; height:9px;">
                                            <tr>
                                                <td bgcolor="#25856A" style="height:9px;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:13px 0 7px; color:#52675D; font-size:12px;">
                                        Expenses
                                    </td>
                                    <td align="right" style="padding:13px 0 7px; color:#D96868; font-size:12px; font-weight:bold;">
                                        {{ number_format($expensePercentage, 1) }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" bgcolor="#F3E1E1" style="height:9px;">
                                        <table role="presentation" width="{{ $expensePercentage }}%" style="width:{{ $expensePercentage }}%; height:9px;">
                                            <tr>
                                                <td bgcolor="#D96868" style="height:9px;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- Category breakdown -->
                            @if (!empty($allCategories) && count($allCategories) > 0)
                            <h2 style="margin:29px 0 12px; color:#143D32; font-size:17px;">
                                Category-wise Activity
                            </h2>

                            <table role="presentation" width="100%" style="border:1px solid #E1EDE4;">
                                <tr bgcolor="#F2FAF2">
                                    <td style="padding:12px; color:#52675D; font-size:11px; font-weight:bold;">
                                        CATEGORY
                                    </td>
                                    <td align="right" style="padding:12px; color:#52675D; font-size:11px; font-weight:bold;">
                                        AMOUNT
                                    </td>
                                </tr>

                                @foreach ($allCategories as $category)
                                <tr>
                                    <td style="padding:12px; color:#52675D; font-size:13px; border-top:1px solid #E1EDE4;">
                                        {{ data_get($category, 'name', 'Category') }}
                                    </td>

                                    <td align="right" style="padding:12px; color:#143D32; font-size:13px; font-weight:bold; border-top:1px solid #E1EDE4;">
                                        ₹{{ number_format((float) data_get($category, 'amount', 0), 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                            @endif

                            <!-- Closing message -->
                            <h2 style="margin:28px 0 9px; color:#143D32; font-size:17px;">
                                Keep moving forward!
                            </h2>

                            <p style="margin:0; color:#52675D; font-size:14px; line-height:1.8;">
                                Understanding where your money goes is a great step towards better financial habits. Keep tracking, stay mindful and make every month count.
                            </p>

                            <!-- Open app button -->
                            <table
                                role="presentation"
                                width="100%"
                                bgcolor="#F2FAF2"
                                style="margin-top:27px; border:1px solid #E1EDE4;">
                                <tr>
                                    <td align="center" style="padding:22px 18px;">

                                        <h2 style="margin:0 0 9px; color:#143D32; font-size:17px;">
                                            Want to explore more?
                                        </h2>

                                        <p style="margin:0; color:#52675D; font-size:13px; line-height:1.8;">
                                            Open the Finance Manager app and visit the
                                            <strong style="color:#143D32;">Insights</strong>
                                            section to explore your monthly reports and financial insights.
                                        </p>

                                    </td>
                                </tr>
                            </table>

                            <p style="margin:19px 0 0; color:#78857E; font-size:12px; line-height:1.7; text-align:center;">
                                You can also open Finance Manager and visit the Insights section to explore more.
                            </p>

                            <p style="margin:25px 0 0; color:#52675D; font-size:14px; line-height:1.7;">
                                Thanks for being with us.
                                <br><br>
                                <strong style="color:#143D32;">Finance Manager Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="footer" align="center" bgcolor="#F2FAF2" style="padding:22px 30px; border-top:1px solid #E1EDE4;">

                            <p style="margin:0 0 7px; color:#78857E; font-size:12px; line-height:1.7;">
                                This is your monthly financial summary from Finance Manager.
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
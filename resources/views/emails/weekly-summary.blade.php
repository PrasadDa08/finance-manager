<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Weekly summary</title>
</head>
<body style="font-family: system-ui, sans-serif; color: #143D32; line-height: 1.5;">
  <h1 style="font-size: 20px;">Your weekly summary</h1>
  <p>Hi {{ $userName }},</p>
  <p>Here’s how money moved <strong>{{ $rangeLabel }}</strong>.</p>

  <table cellpadding="6" style="border-collapse: collapse;">
    <tr><td>Income</td><td align="right"><strong>₹{{ number_format($income, 0) }}</strong></td></tr>
    <tr><td>Expense</td><td align="right"><strong>₹{{ number_format($expense, 0) }}</strong></td></tr>
    <tr><td>Net</td><td align="right"><strong>₹{{ number_format($net, 0) }}</strong></td></tr>
  </table>

  @if (count($topCategories) > 0)
    <h2 style="font-size: 16px; margin-top: 24px;">Top expenses</h2>
    <ul>
      @foreach ($topCategories as $row)
        <li>{{ $row['name'] }} — ₹{{ number_format($row['amount'], 0) }}</li>
      @endforeach
    </ul>
  @endif

  <p style="margin-top: 24px;">
    <a href="{{ config('app.frontend_url', config('app.url')) }}"
       style="background:#143D32;color:#fff;padding:10px 16px;text-decoration:none;border-radius:8px;">
      Open Finance Manager
    </a>
  </p>

  <p style="color:#78857E;font-size:13px;">Thanks,<br>{{ config('app.name', 'Finance Manager') }}</p>
</body>
</html>
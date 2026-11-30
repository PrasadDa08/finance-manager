<?php

namespace App\Services\Insights;

class InsightDetector
{
    public function detect(array $snapshot): array
    {
        $insights = [];
        $summary = $snapshot['summary'] ?? [];
        $categories = array_values($snapshot['expense_by_category'] ?? []);
        $daily = $snapshot['daily'] ?? [];

        // 1. Top category
        if (!empty($categories)) {
            $top = $categories[0]; // already sorted desc by amount
            $insights[] = [
                'type' => 'top_category',
                'severity' => 'info',
                'title' => 'Top spending category',
                'message' => sprintf(
                    '%s is your largest expense this month at ₹%s (%s%% of spending).',
                    $top['category'],
                    number_format($top['current_expense'], 0),
                    $top['current_vs_last_month_percentage']
                ),
            ];
        }

        // 2. vs last month
        $vs = (float) ($summary['expense_vs_last_month_percent'] ?? 0);
        if ($vs > 5) {
            $insights[] = [
                'type' => 'month_compare',
                'severity' => 'warning',
                'title' => 'Compared to last month',
                'message' => sprintf(
                    'You spent %s%% more than last month.',
                    abs($vs)
                ),
            ];
        } elseif ($vs < -5) {
            $insights[] = [
                'type' => 'month_compare',
                'severity' => 'positive',
                'title' => 'Compared to last month',
                'message' => sprintf(
                    'You spent %s%% less than last month.',
                    abs($vs)
                ),
            ];
        } else {
            $insights[] = [
                'type' => 'month_compare',
                'severity' => 'info',
                'title' => 'Compared to last month',
                'message' => 'Your spending is similar to last month.',
            ];
        }

        // 3. Savings rate
        $rate = (float) ($summary['savings_rate_percent'] ?? 0);
        $net = (float) ($summary['net'] ?? 0);
        if (($summary['total_income'] ?? 0) > 0) {
            $insights[] = [
                'type' => 'savings_rate',
                'severity' => $rate >= 20 ? 'positive' : ($rate < 0 ? 'warning' : 'info'),
                'title' => 'Savings rate',
                'message' => sprintf(
                    'You saved %s%% of your income this month (₹%s).',
                    $rate,
                    number_format($net, 0)
                ),
            ];
        }

        // 4. Month-end projection (estimate)
        $projected = (float) ($daily['projected_month_expense'] ?? 0);
        $expense = (float) ($summary['total_expense'] ?? 0);
        if ($projected > 0 && !empty($snapshot['is_current_month'])) {
            $insights[] = [
                'type' => 'projection',
                'severity' => 'info',
                'title' => 'Month-end estimate',
                'message' => sprintf(
                    'At your current pace, estimated expenses by month-end are about ₹%s. This is an estimate only.',
                    number_format($projected, 0)
                ),
            ];
        }

        // 5. Savings idea from top category
        if (!empty($categories) && ($categories[0]['amount'] ?? 0) >= 500) {
            $top = $categories[0];
            $save = round($top['amount'] * 0.3, 0);
            $insights[] = [
                'type' => 'savings_idea',
                'severity' => 'info',
                'title' => 'Savings opportunity',
                'message' => sprintf(
                    'Spending on %s is ₹%s this month. Cutting about 30%% could save around ₹%s.',
                    $top['name'],
                    number_format($top['amount'], 0),
                    number_format($save, 0)
                ),
            ];
        }

        return $insights;
    }
}

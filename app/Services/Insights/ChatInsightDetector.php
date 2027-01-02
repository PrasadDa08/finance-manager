<?php

namespace App\Services\Insights;


class ChatInsightDetector
{

    public function ans(array $snapshot, string $questionId): string
    {

        $summary = $snapshot['summary'] ?? [];

        $categories = array_values($snapshot['expense_by_category'] ?? []);
        $daily = $snapshot['daily'] ?? [];

        $income   = (float) ($summary['total_income'] ?? 0);
        $expense  = (float) ($summary['total_expense'] ?? 0);
        $net      = (float) ($summary['net'] ?? 0);
        $rate     = (float) (round($summary['savings_rate_percent'], 2) ?? 0);

        $lastIncome  = (float) ($summary['last_month_income'] ?? 0);
        $lastExpense = (float) ($summary['last_month_expense'] ?? 0);
        $lastNet     = (float) ($summary['last_month_net'] ?? 0);
        $expenseVsLast = round($summary['expense_vs_last_month_percent'], 2) ?? 0;

        $ans = match ($questionId) {

            'summary' => $expense <= 0 ? "No expenses found for this month." : ($net >= 0
                ? "You had a good financial month. You earned ₹{$income} and spent ₹{$expense}, leaving ₹{$net}. You saved {$rate}% of your income. Your spending stayed within your income."
                : "This month was tight. You earned ₹{$income} and spent ₹{$expense}, so you overspent by ₹" . abs($net) . ". Your savings rate was {$rate}%. A few controlled days can improve next month."),

            'top_category' => match (true) {
                count($categories) === 0 =>
                "No expenses found for this month.",
                count($categories) === 1 =>
                "Your highest spending category was {$categories[0]['category']} at ₹{$categories[0]['current_expense']}.",
                default =>
                "Your highest spending category was " . $categories[0]['category'] . " at ₹" . $categories[0]['current_expense'] . " (" . round($categories[0]['current_vs_last_month_percentage'], 2) . "% vs last month for that category). " . $categories[1]['category'] . "came second at ₹" . $categories[1]['current_expense'] . ". Review " . $categories[0]['category'] . " if you want to cut spending.",
            },

            'net' => $expense <= 0 ? "No expenses found for this month." : ($net >= 0
                ? "You saved ₹{$net} this month. That is {$rate}% of your income of ₹{$income}."
                : "You did not save this month. You finished ₹" . abs($net) . " short (spent more than you earned). Income was ₹{$income}."),

            'overspend' =>  $expense <= 0 ? "No expenses found for this month." : ($net >= 0
                ? "No. You earned ₹{$income} and spent ₹{$expense}. You spent ₹{$net} less than you earned, so you stayed within your income."
                : "Yes. You earned ₹{$income} and spent ₹{$expense}. You spent ₹" . abs($net) . " more than you earned."),

            'biggest_day' => empty($daily['biggest_day_spent'])
                ? "No expenses recorded for this month."
                : "Your highest spending day was {$daily['biggest_day_spent']}, when you spent ₹{$daily['biggest_day_amount']}. That was" . round($daily['biggest_amount_vs_overall_expesns'], 2) . "% of your total monthly expenses.",

            'vs_last' => $expense <= 0 ? "No expenses recorded for this month. Can't compare last month expenses" : ($expense <= $lastExpense
                ? "You did better on spending. Expenses went from ₹{$lastExpense} to ₹{$expense} (change {$expenseVsLast}%)."
                : "Spending was higher than last month. Expenses went from ₹{$lastExpense} to ₹{$expense} (change {$expenseVsLast}%)."),

            'summary_last' => $lastExpense <= 0 ? "No expenses recorded for this month." : ($lastNet >= 0
                ? "Last month you earned ₹{$lastIncome} and spent ₹{$lastExpense}, leaving ₹{$lastNet} in savings."
                : "Last month you earned ₹{$lastIncome} and spent ₹{$lastExpense}, and finished ₹" . abs($lastNet) . " short."),

            default => "I don't have an answer for that question yet.",
        };

        return $ans;
    }
}

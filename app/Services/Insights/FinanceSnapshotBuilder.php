<?php

namespace App\Services\Insights;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;

class FinanceSnapshotBuilder
{
    public function build(User $user, string $month): array
    {
        $month = substr($month, 0, 7);

        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $end = (clone $start)->endOfMonth();

        $monthStart = $start->toDateString();
        $monthEnd = $end->toDateString();

        $prevStart = (clone $start)->subMonth()->startOfMonth();
        $prevEnd = (clone $prevStart)->endOfMonth();

        $totalIncome = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        $totalExpense = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        $net = $totalIncome - $totalExpense;

        $savingsRate = $totalIncome > 0 ? round(($net / $totalIncome) * 100, 1) : 0;

        $lastMonthExpense = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->sum('amount') ?? 0;

        $lastMonthIncome = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->sum('amount') ?? 0;

        $lastNet = ($lastMonthIncome - $lastMonthExpense) ?? 0;

        if ($lastMonthExpense > 0) {
            $expenseVsLast = round((($totalExpense - $lastMonthExpense) / $lastMonthExpense) * 100, 1);
        } else {
            $expenseVsLast = $totalExpense > 0 ? 100 : 0;
        }

        $expenseByCategory = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd])->selectRaw('category_id, SUM(amount) as total_amt')->groupBy('category_id')->orderByDesc('total_amt')->get();

        $lastExpenseByCategory = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->selectRaw('category_id, SUM(amount) as last_amt')->groupBy('category_id')->orderByDesc('last_amt')->get()->keyBy('category_id');

        $byCaregoryVsLast = $expenseByCategory->map(function ($catExp) use ($lastExpenseByCategory, $totalExpense) {
            $category = Category::find($catExp->category_id);
            $totalExpAmount = $catExp->total_amt ?? 0;
            $totalLastAmt = $lastExpenseByCategory->get($catExp->category_id)?->last_amt ?? 0;

            $catExpenseVsOverallExpense = $totalExpense > 0 ? ($totalExpAmount / $totalExpense) * 100 : 0;

            $net = $totalExpAmount - $totalLastAmt;

            if ($totalLastAmt > 0) {
                $vsPercentage = $net > 0 ?  round(($net / $totalLastAmt) * 100, 1) . "%" : round(($net / $totalLastAmt) * 100, 1);
            } else {
                $vsPercentage = "+100";
            }

            return [
                'category' => $category->name,
                'current_expense' => $totalExpAmount,
                'last_month_expense' => $totalLastAmt,
                'current_vs_last_month_percentage' => $vsPercentage,
                'current_expense_vs_overall_expense' => $catExpenseVsOverallExpense,
                'status' => $vsPercentage > 0 ? "Positive" : "Negative"
            ];
        });

        $daysInMonth = $start->daysInMonth;

        $today = Carbon::today();

        if ($today->lt($start)) {
            $daysElasped = 0;
        } else if ($today->gt($end)) {
            $daysElasped = $daysInMonth;
        } else {
            $daysElasped = $today->day;
        }

        $daysRemaining = max($daysInMonth - $daysElasped, 0);

        $dateViseExpenses = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd])->selectRaw('transaction_date, Sum(amount) as total')->groupBy('transaction_date')->pluck('total', 'transaction_date');

        $biggestDay = $dateViseExpenses->search($dateViseExpenses->max());
        $biggestAmount = (float) $dateViseExpenses->max() ?? 0;

        $biggestAmountVsOverall = $totalExpense > 0 ? ($biggestAmount / $totalExpense) * 100 : 0;


        $averagDailyLimit = round($totalExpense / $daysInMonth, 2) ?? 0;

        $noOfOverspentDays = $dateViseExpenses->filter(function ($dayTotal) use ($averagDailyLimit) {

            return (float)$dayTotal > $averagDailyLimit;
        })->count();

        $avgDaily = $daysElasped > 0 ? round($totalExpense / $daysElasped, 2) : 0;
        $projected = $daysElasped > 0 ? round(($totalExpense / $daysElasped) * $daysInMonth, 0) : 0;

        return [
            'month' => $month,
            'month_start' => $monthStart,
            'month_end' => $monthEnd,
            'is_current_month' => $start->isSameMonth(Carbon::now()),
            'summary' => [
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'net' => $net,
                'savings_rate_percent' => $savingsRate,
                'last_month_income' => $lastMonthIncome,
                'last_month_expense' => $lastMonthExpense,
                'last_month_net' => $lastNet,
                'expense_vs_last_month_percent' => $expenseVsLast,
                'status' => $net > 0 ? "Saved" : "Exceeded",
            ],
            'expense_by_category' => $byCaregoryVsLast->values()->all(),

            'daily' => [
                'days_in_month' => $daysInMonth,
                'days_elapsed' => $daysElasped,
                'days_remaining' => $daysRemaining,
                'avg_daily_expense' => $avgDaily,
                'biggest_day_spent' => $biggestDay,
                'biggest_day_amount' => $biggestAmount,
                'biggest_amount_vs_overall_expesns' => $biggestAmountVsOverall,
                'no_of_overspent_days' => $noOfOverspentDays,
                'projected_month_expense' => $projected,
            ],
        ];
    }
}

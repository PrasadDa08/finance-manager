<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        $accountId = $validated['account_id'] ?? null;

        $month = Carbon::now();

        $monthStart = $month->copy()->startOfMonth()->toDateString();
        $monthEnd = $month->copy()->endOfMonth()->toDateString();

        if ($accountId) {
            $account = Account::where('id', $accountId)->where('user_id', $user->id)->first();

            if (!$account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account does not belong to you',
                ], 403);
            }
        }


        $transactionsQuery = Transaction::where('user_id', $user->id)->whereBetween('transaction_date', [$monthStart, $monthEnd]);

        if ($accountId) {
            $transactionsQuery->where('account_id', $accountId);
        }

        $filterQuery = clone $transactionsQuery;

        $totalIncome = (clone $filterQuery)->where('type', 'income')->sum('amount');

        $totalExpense = (clone $filterQuery)->where('type', 'expense')->sum('amount');

        // $totalBalance = $this->calculateBalance($user->id, $accountId);

        $recentTransactions = (clone $filterQuery)->with(['account:id,name', 'category:id,name,type'])->orderBy('transaction_date', 'desc')->orderBy('id', 'desc')->limit(5)->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard data fetched successfully',
            'data' => [
                'filters' => [
                    'account_id' => $accountId,
                ],
                'summary' => [
                    // 'total_balance' => round((float) $totalBalance, 2),
                    'total_income' => round((float) $totalIncome, 2),
                    'total_expense' => round((float) $totalExpense, 2),
                    'net' => round((float) $totalIncome - (float) $totalExpense, 2),
                ],
                'recent_transactions' => $recentTransactions,
            ]
        ]);
    }



    // private function calculateBalance(int $userId, ?int $accountId = null): float
    // {
    //     $accountsQuery = Account::where('user_id', $userId);

    //     if ($accountId) {
    //         $accountsQuery->where('id', $accountId);
    //     }

    //     $accounts = $accountsQuery->get();

    //     $balance = 0;

    //     foreach ($accounts as $account) {
    //         $txQuery = Transaction::where('user_id', $userId)->where('account_id', $account->id);

    //         $income = (clone $txQuery)->where('type', 'income')->sum('amount');
    //         $expense = (clone $txQuery)->where('type', 'expense')->sum('amount');

    //         $balance += (float) $account->opening_balance + (float) $income - (float) $expense;
    //     }

    //     return $balance;
    // }

    public function dailySpendVelocity()
    {

        $user = auth('sanctum')->user();

        $today = Carbon::now()->format("Y-m-d");

        $monthStart = Carbon::now()->startOfMonth()->format("Y-m-d");

        $monthEnd = Carbon::now()->endOfMonth()->format("Y-m-d");

        $totalIncome = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        $daysInMonth = Carbon::now()->startOfMonth()->daysInMonth();

        $dailyLimit = round((float)$totalIncome / $daysInMonth, 2);

        $todaySpending = Transaction::where('user_id', $user->id)->where('type', 'expense')->where('transaction_date', $today)->sum('amount');

        $remainingAmount = round((float) $dailyLimit - $todaySpending, 2);

        $state = "On Track";

        if (($dailyLimit > 0) && ((($todaySpending / $dailyLimit) * 100) > 80)) {
            if ((($todaySpending / $dailyLimit) * 100) >= 100) {
                $state = "Over Limit";
            } else {
                $state = "Near Limit";
            }
        }

        return response()->json([
            "success" => true,
            "message" => "Daily spend velocity fetched successfully",
            "data" => [
                'daily_limit' => $dailyLimit,
                'today_spend' => round((float)$todaySpending, 2),
                'remaining_amount' => $remainingAmount,
                'spent_percentage' => $dailyLimit > 0 ? round((float)($todaySpending / $dailyLimit) * 100) : 0,
                'state' => $state,
            ]
        ]);
    }

    public function categoryWisePercentage()
    {

        $monthStart = Carbon::now()->startOfMonth()->format("Y-m-d");

        $monthEnd = Carbon::now()->endOfMonth()->format("Y-m-d");

        $user = auth('sanctum')->user();

        $totalIncome = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        $catWisePercent = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd])->selectRaw('category_id, SUM(amount) as total_amount')->groupBy('category_id')->orderByDesc('total_amount')->with('category:id,name')->get()->map(function ($cat) use ($totalIncome) {

            $percent = ($totalIncome > 0) ? round(($cat->total_amount / $totalIncome) * 100, 2) : 0;

            return [
                'cat_id' => $cat->category_id,
                'cat_name' => $cat?->category->name,
                'cat_spending' => $cat->total_amount,
                'percent' => $percent,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'catwise percentage fetched successfully',
            'data' => [
                'month' => Carbon::now()->format('m-Y'),
                'total_income' => $totalIncome,
                'category_percentage' => $catWisePercent
            ],
        ]);
    }
}

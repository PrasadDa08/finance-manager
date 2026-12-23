<?php

namespace App\Services;

use App\Mail\MonthlyInsightMail;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class MonthlyInsightMailService
{
    public function __construct(public EmailLogService $emailLogs) {}

    public function sendForUser(User $user)
    {

        $month = Carbon::now()->startOfMonth()->subMonth();

        $monthStart = $month->copy()->toDateString();

        $monthEnd = $month->copy()->endOfMonth()->toDateString();

        $period = $month->copy()->format('Y-m');

        if ($this->emailLogs->alreadySent($user->id, 'monthly_summary', null, null, $period)) {
            return false;;
        };

        $income = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        $expense = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('amount');

        if ($income <= 0 && $expense <= 0) {
            return false;
        }

        $allCategories = Transaction::where('transactions.user_id', $user->id)->where('transactions.type', 'expense')->whereBetween('transactions.transaction_date', [$monthStart, $monthEnd])->join('categories', 'categories.id', '=', 'transactions.category_id')->selectRaw('categories.name as name, SUM(transactions.amount) as amount')->groupBy('categories.id', 'categories.name')->orderBy('amount', 'desc')->get()->map(fn($r) => ['name' => $r->name, 'amount' => $r->amount])->all();

        $net = $income - $expense;

        Mail::to($user->email)->send(new MonthlyInsightMail($user->name, $period, $income, $expense, $net, $allCategories));

        $this->emailLogs->markSent($user->id, 'monthly_summary', null, null, $period);

        return true;
    }
}

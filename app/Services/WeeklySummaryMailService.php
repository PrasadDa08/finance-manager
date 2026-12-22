<?php

namespace App\Services;

use App\Mail\WeeklySummaryMail;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class WeeklySummaryMailService
{
    public function __construct(private EmailLogService $emailLog) {}

    public function previousWeekRange(?Carbon $now = null)
    {
        $now = $now ?? Carbon::now();

        $from = $now->copy()->startOfWeek(Carbon::MONDAY)->subWeek()->startOfDay();

        $to = $from->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

        return [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'period' => $from->format('o-\WW'),
            'label' => $from->format('j M') . ' - ' . $to->format('j M Y'),
        ];
    }

    public function sendForUser(User $user, ?array $range)
    {
        $range = $range ?? $this->previousWeekRange();

        $period = $range['period'];

        if ($this->emailLog->alreadySent($user->id, 'weekly_summary', null, null, $period)) {
            return false;
        }

        $income = Transaction::where('user_id', $user->id)->where('type', 'income')->whereBetween('transaction_date', [$range['from'], $range['to']])->sum('amount');

        $expense = Transaction::where('user_id', $user->id)->where('type', 'expense')->whereBetween('transaction_date', [$range['from'], $range['to']])->sum('amount');

        if ($income <= 0 && $expense <= 0) {
            return false;
        }

        $topCategories = Transaction::where('transactions.user_id', $user->id)->where('transactions.type', 'expense')->whereBetween('transactions.transaction_date', [$range['from'], $range['to']])->join('categories', 'categories.id', '=', 'transactions.category_id')->selectRaw('categories.name as name, SUM(transactions.amount) as amount')->groupBy('categories.id', 'categories.name')->orderBy('amount', 'Desc')->limit(3)->get()->map(fn($r) => ['name' => $r->name, 'amount' => (float)$r->amount])->all();

        $net = $income - $expense;

        Mail::to($user->email)->send(new WeeklySummaryMail($user->name, $range['label'], $income, $expense, $net, $topCategories));

        $this->emailLog->markSent($user->id, 'weekly_summary', null, null, $period);

        return true;
    }
}

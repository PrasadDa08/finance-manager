<?php

namespace App\Services;

use App\Mail\BudgetThresholdMail;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class BudgetAlertMailService
{
    public function __construct(
        private EmailLogService $emailLogs
    ) {}

    public function checkForUser(User $user, ?int $accountId = null)
    {
        $userId = $user->id;

        $month = Carbon::now();

        $monthStart = $month->copy()->startOfMonth()->toDateString();

        $monthEnd = $month->copy()->endOfMonth()->toDateString();

        $period = $month->copy()->format('Y-m');

        $budgets = Budget::where('user_id', $userId)->whereDate('month_start', $monthStart)->with('account:id,name')->get()->filter(function ($b) use ($accountId) {
            if ($b->type === 'overall') {
                return true;
            }

            return $accountId && (int) $b->account_id === $accountId;
        });

        foreach ($budgets as $budget) {
            if ($budget->type == 'account' && $accountId && $budget->account_id !== $accountId) {
                continue;
            }

            $spentQuery = Transaction::query()->where('user_id', $userId)->where('type', 'expense')->whereBetween('transaction_date', [$monthStart, $monthEnd]);

            if ($budget->type == 'account') {
                $spentQuery->where('account_id', $accountId);
            }

            $spent = (float) $spentQuery->sum('amount');
            $limit = (float) $budget->amount;

            if ($limit <= 0) {
                continue;
            }

            $ratio = $spent / $limit;
            $label = $budget->type === 'overall'
                ? 'Overall'
                : ($budget->account->name ?? 'Account');

            if ($ratio >= 1.0) {
                $this->sendIfNeeded($user, $budget, 'budget_100', $period, 'over', $label, $spent, $limit);
            }

            if ($ratio >= 0.8) {
                $this->sendIfNeeded($user, $budget, 'budget_80', $period, 'near', $label, $spent, $limit);
            }
        }
    }


    private function sendIfNeeded(
        User $user,
        Budget $budget,
        string $type,
        string $period,
        string $status,
        string $label,
        float $spent,
        float $limit
    ): void {

        if ($this->emailLogs->alreadySent($user->id, $type, 'budget', $budget->id, $period))  {
            return;
        };

        Mail::to($user->email)->send(new BudgetThresholdMail($user->name, $label, $status, $spent, $limit));

        $this->emailLogs->markSent($user->id, $type, 'budget', $budget->id, $period);
    }
}



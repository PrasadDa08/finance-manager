<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\BudgetAlertMailService;
use App\Services\EmailLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBudgetAlertMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId, public ?int $accountId = null) {}

    /**
     * Execute the job.
     */
    public function handle(BudgetAlertMailService $budgetAlert): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->email) {
            return;
        }

        $budgetAlert->checkForUser($user, $this->accountId);
    }
}

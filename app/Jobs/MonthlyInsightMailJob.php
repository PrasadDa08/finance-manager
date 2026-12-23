<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\MonthlyInsightMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class MonthlyInsightMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(MonthlyInsightMailService $monthlyInsight): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->email) {
            return;
        }

        $monthlyInsight->sendForUser($user);
    }
}

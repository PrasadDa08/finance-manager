<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\WeeklySummaryMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWeeklySummaryMailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId, public ?array $range = null) {}

    /**
     * Execute the job.
     */
    public function handle(WeeklySummaryMailService $summaryMail): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->email) {
            return;
        }

        $summaryMail->sendForUser($user, $this->range);
    }
}

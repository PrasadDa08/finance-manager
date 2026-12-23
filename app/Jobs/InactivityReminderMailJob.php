<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\InactivityReminderMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class InactivityReminderMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId) {}

    /**
     * Execute the job.
     */
    public function handle(InactivityReminderMailService $inactivityReminder): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->email) {
            return;
        }

        $inactivityReminder->sendIfInactive($user);
    }
}

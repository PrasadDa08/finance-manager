<?php

namespace App\Jobs;

use App\Mail\PasswordChangedMail;
use App\Models\User;
use App\Services\EmailLogService;
use App\Services\SecurityMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPasswordChangedMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId) {}

    /**
     * Execute the job.
     */
    public function handle(SecurityMailService $securityMail, EmailLogService $emailLog): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->email) {
            return;
        };

        $period = now()->toDateString();

        $securityMail->send($user);
        $emailLog->markSent($user->id, 'password_changed', null, null, $period);
    }
}

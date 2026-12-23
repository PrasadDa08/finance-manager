<?php

namespace App\Console\Commands;

use App\Jobs\InactivityReminderMailJob;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('emails:inactive')]
#[Description('Dispatch emails to inactive users')]
class DispatchUserInactivityEmailJob extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dispatched = 0;

        User::whereNotNull('email')->where('email', '!=', '')->chunkById(100, function ($users) use (&$dispatched) {
            foreach ($users as $user) {

                InactivityReminderMailJob::dispatch($user->id);

                $dispatched++;
            }
        });

        $this->info("Inactive User email jobs dispatched: {$dispatched}");

        return self::SUCCESS;
    }
}

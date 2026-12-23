<?php

namespace App\Console\Commands;

use App\Jobs\SendWeeklySummaryMailJob;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('emails:weekly-summary')]
#[Description('Dispatch weekly summary emails to users')]
class DispatchWeeklySummaryMailJobs extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dispatched = 0;

        User::whereNotNull('email')->where('email', '!=', '')->chunkById(100, function ($users) use (&$dispatched) {
            foreach ($users as $user) {

                SendWeeklySummaryMailJob::dispatch($user->id);

                $dispatched++;
            }
        });

        $this->info("Weekly summary jobs dispatched: {$dispatched}");

        return self::SUCCESS;
    }
}

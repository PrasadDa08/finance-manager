<?php

namespace App\Console\Commands;

use App\Jobs\MonthlyInsightMailJob;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('emails:monthly-summary')]
#[Description('Dispatch monthly summary emails to users')]
class DispatchMonthlySummaryEmailJob extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dispatched = 0;

        User::whereNotNull('email')->where('email', '!=', '')->chunkById(100, function ($users) use (&$dispatched) {
            foreach ($users as $user) {

                MonthlyInsightMailJob::dispatch($user->id);

                $dispatched++;
            }
        });

        $this->info("Monthly summary jobs dispatched: {$dispatched}");

        return self::SUCCESS;
    }
}

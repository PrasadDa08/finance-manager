<?php

namespace App\Services;

use App\Mail\InactivityReminderMail;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class InactivityReminderMailService
{
    public function __construct(public EmailLogService $emailLogs) {}

    private function lastActivityDate(User $user): ?Carbon
    {
        $lastTxn = Transaction::where('user_id', $user->id)->max('transaction_date');

        $lastTransfer = Transfer::where('user_id', $user->id)->max('transfer_date');

        $dates = array_filter([$lastTxn, $lastTransfer]);

        if (count($dates) === 0) {
            return null;
        }

        $latest = max($dates);

        return Carbon::parse($latest)->startOfDay();
    }

    public function sendIfInactive(User $user): bool
    {
        if (!$user->email) {
            return false;
        }

        $period = Carbon::now()->format('Y-m');

        if ($this->emailLogs->alreadySent($user->id, 'inactive', null, null, $period)) {
            return false;
        }

        $lastActivity = $this->lastActivityDate($user);

        if ($lastActivity === null) {
            $lastActivity = $user->created_at ? Carbon::parse($user->created_at) : null;
        }

        if ($lastActivity === null) {
            return false;
        }

        $daysInactive = $lastActivity->startOfDay()->diffInDays(Carbon::now()->startOfDay());

        if ($daysInactive < 14) {
            return false;
        }

        Mail::to($user->email)->send(new InactivityReminderMail($user->name, $daysInactive));

        $this->emailLogs->markSent($user->id, 'inactive', null, null, $period);

        return true;
    }
}

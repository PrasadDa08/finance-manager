<?php

namespace App\Services;

use App\Models\EmailLog;
use Carbon\Carbon;

class EmailLogService
{

    public function alreadySent(int $userId, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $period = null): bool
    {
        return EmailLog::query()->where('user_id', $userId)->where('type', $type)->where('reference_type', $referenceType)->where('reference_id', $referenceId)->where('period', $period)->exists();
    }

    public function markSent(int $userId, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $period = null): void
    {
        EmailLog::create([
            'user_id' => $userId,
            'type' => $type,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'period' => $period,
            'sent_at' => Carbon::now(),
        ]);
    }
}

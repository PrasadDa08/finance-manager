<?php

namespace App\Services;

use App\Models\ConsentLog;
use App\Models\User;
use Illuminate\Http\Request;

class ConsentService
{
    public function accept(User $user, string $source, ?Request $request = null): void
    {
        $now = now();

        $user->forceFill(['terms_accepted_at' => $now])->save();

        ConsentLog::create([
            'user_id' => $user->id,
            'terms_version' => config('legal.terms_version', '2026-12-25'),
            'privacy_version' => config('legal.privacy_version', '2026-12-25'),
            'action' => 'accepted',
            'source' => $source,
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'accepted_at' => $now,
        ]);
    }

    public function withdraw(User $user, ?Request $request = null): void
    {
        $user->forceFill(['terms_accepted_at' => null])->save();

        ConsentLog::create([
            'user_id' => $user->id,
            'terms_version' => config('legal.terms_version', '2026-12-25'),
            'privacy_version' => config('legal.privacy_version', '2026-12-25'),
            'action' => 'withdrawn',
            'source' => 'profile',
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'accepted_at' => now(),
        ]);
    }
}

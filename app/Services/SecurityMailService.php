<?php

namespace App\Services;

use App\Mail\PasswordChangedMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class SecurityMailService
{
    public function send(User $user)
    {
        return Mail::to($user->email)->send(new PasswordChangedMail($user->name, Carbon::now()->format('d-m-Y h:i A')));
    }
}

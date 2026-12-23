<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('emails:weekly-summary')->weeklyOn(1, '9:30')->withoutOverlapping();

Schedule::command('emails:monthly-summary')->monthlyOn(1, '9:00')->withoutOverlapping();

Schedule::command('emails:inactive')->dailyAt('10:00')->withoutOverlapping();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('emails:weekly-summary')->everyMinute()->mondays()->withoutOverlapping();

Schedule::command('emails:monthly-summary')->everyMinute()->monthlyOn(1)->withoutOverlapping();

Schedule::command('emails:inactive')->everyMinute()->withoutOverlapping();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('Mata3em:trial-ending-emails')->dailyAt('09:00');
Schedule::command('Mata3em:suspend-expired-trials')->dailyAt('00:00');

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('luminary:backup')
    ->dailyAt(config('luminary.backups.scheduled_time', '01:30'))
    ->withoutOverlapping();

Schedule::command('luminary:backup:verify')
    ->dailyAt('02:00')
    ->withoutOverlapping();

Schedule::command('luminary:performance-smoke --iterations=25')
    ->dailyAt('02:30')
    ->withoutOverlapping();

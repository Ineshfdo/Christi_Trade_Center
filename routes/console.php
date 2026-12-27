<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('products:notify-expiring')->dailyAt('08:00');
Schedule::command('pos:email-daily-sales')->timezone('Asia/Colombo')->dailyAt('22:00');
Schedule::command('pos:email-daily-sales')->timezone('Asia/Colombo')->dailyAt('23:55');

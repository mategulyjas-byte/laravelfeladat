<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('delete_old_registrations_2days', function () {

    foreach (User::whereNull('email_verified_at')->get() as $user) {

        $date = date('Y-m-d H:i:s', strtotime('-2 days'));
    }

    if ($user->created_at < $date) {
        $user->delete();
    }

});

Artisan::command('delete_old_password_token_10min', function () {

    foreach (User::wherenotNull('password_token_send_at')->get() as $user) {

        $date = date('Y-m-d H:i:s', strtotime('-10 min'));
    }

    if ($user->password_token_send_at < $date) {
        $user->password_token = null;
        $user->password_token_send_at = null;
        $user->save();
    }

});

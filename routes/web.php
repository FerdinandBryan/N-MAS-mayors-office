<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-email', function () {
    try {
        Mail::raw('Test email from N-MAS', function ($message) {
            $message->to('ferdinandbryanderpo0307@gmail.com')
                    ->subject('Test Email');
        });
        return 'Email sent successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

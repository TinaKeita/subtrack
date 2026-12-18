<?php

use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/subscriptions');

Route::resource('subscriptions', SubscriptionController::class)->except('show');
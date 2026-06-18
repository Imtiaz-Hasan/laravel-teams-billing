<?php

use Crewkit\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

// POST {prefix}/stripe/webhook receives billing events. Loaded by the service
// provider only when crewkit.billing.webhook.enabled is true.
Route::post('/stripe/webhook', StripeWebhookController::class)->name('crewkit.stripe.webhook');

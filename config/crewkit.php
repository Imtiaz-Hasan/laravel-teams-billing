<?php

use Crewkit\Enums\TeamRole;

return [

    /*
    |--------------------------------------------------------------------------
    | Role permissions
    |--------------------------------------------------------------------------
    | Map each role to the permissions it grants. "*" means every permission.
    | Crewkit::can() checks against this map.
    */
    'permissions' => [
        TeamRole::OWNER->value => ['*'],
        TeamRole::ADMIN->value => ['team.view', 'team.manage', 'members.manage', 'billing.view'],
        TeamRole::MEMBER->value => ['team.view'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Invitations
    |--------------------------------------------------------------------------
    */
    'invitations' => [
        'expires_days' => (int) env('CREWKIT_INVITE_EXPIRES_DAYS', 14),
    ],

    /*
    |--------------------------------------------------------------------------
    | Billing
    |--------------------------------------------------------------------------
    | Map Stripe price ids to plans, and set the webhook signing secret. The
    | webhook route is off by default.
    */
    'billing' => [
        'webhook' => [
            'enabled' => (bool) env('CREWKIT_WEBHOOK_ENABLED', false),
            'prefix' => env('CREWKIT_WEBHOOK_PREFIX', 'crewkit'),
            'middleware' => ['api'],
            'secret' => env('CREWKIT_STRIPE_WEBHOOK_SECRET'),
            'tolerance' => (int) env('CREWKIT_STRIPE_TOLERANCE', 300),
        ],
        'plans' => [
            // 'price_xxx' => 'pro',
        ],
    ],

];

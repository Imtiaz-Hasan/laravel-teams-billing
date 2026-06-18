<?php

namespace Crewkit\Http\Controllers;

use Crewkit\Billing\StripeSignature;
use Crewkit\Enums\TeamPlan;
use Crewkit\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receives Stripe billing webhooks, verifies the signature, and updates the matching
 * team's plan and billing status. Maps price ids to plans via config.
 */
class StripeWebhookController
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = (string) config('crewkit.billing.webhook.secret', '');
        $payload = $request->getContent();

        if ($secret !== '' && ! StripeSignature::verify(
            $payload,
            (string) $request->header('Stripe-Signature'),
            $secret,
            (int) config('crewkit.billing.webhook.tolerance', 300),
        )) {
            return response()->json(['error' => 'Invalid signature.'], 400);
        }

        $event = json_decode($payload, true) ?: [];
        $type = $event['type'] ?? null;

        if (in_array($type, ['customer.subscription.created', 'customer.subscription.updated', 'customer.subscription.deleted'], true)) {
            $this->updateSubscription($event['data']['object'] ?? []);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function updateSubscription(array $subscription): void
    {
        $customerId = $subscription['customer'] ?? null;
        if (! $customerId) {
            return;
        }

        $team = Team::where('stripe_customer_id', $customerId)->first();
        if (! $team) {
            return;
        }

        $priceId = $subscription['items']['data'][0]['price']['id'] ?? null;
        $planValue = config('crewkit.billing.plans.'.$priceId);

        $update = [
            'stripe_subscription_id' => $subscription['id'] ?? null,
            'billing_status' => $subscription['status'] ?? null,
        ];

        if ($planValue !== null && ($plan = TeamPlan::tryFrom($planValue)) !== null) {
            $update['plan'] = $plan->value;
            $update['max_users'] = $plan->maxUsers();
        }

        $team->update($update);
    }
}

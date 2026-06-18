<?php

namespace Crewkit\Tests;

use Crewkit\Billing\StripeSignature;
use Crewkit\Enums\TeamPlan;
use Crewkit\Facades\Crewkit;
use Crewkit\Models\Team;

class BillingTest extends TestCase
{
    public function test_signature_verification_round_trips(): void
    {
        $payload = '{"hello":"world"}';
        $header = StripeSignature::sign($payload, 'whsec_test', 1000);

        $this->assertTrue(StripeSignature::verify($payload, $header, 'whsec_test', 300, 1000));
        $this->assertFalse(StripeSignature::verify($payload, $header, 'wrong', 300, 1000));
        $this->assertFalse(StripeSignature::verify('{"tampered":1}', $header, 'whsec_test', 300, 1000));
    }

    public function test_signature_outside_tolerance_is_rejected(): void
    {
        $payload = '{}';
        $header = StripeSignature::sign($payload, 'whsec_test', 1000);

        // now far ahead of the signed timestamp
        $this->assertFalse(StripeSignature::verify($payload, $header, 'whsec_test', 300, 5000));
    }

    public function test_webhook_updates_team_plan(): void
    {
        $team = Crewkit::createTeam('Acme', 1, ['stripe_customer_id' => 'cus_123']);

        $payload = json_encode([
            'type' => 'customer.subscription.updated',
            'data' => ['object' => [
                'id' => 'sub_1',
                'customer' => 'cus_123',
                'status' => 'active',
                'items' => ['data' => [['price' => ['id' => 'price_pro']]]],
            ]],
        ]);

        $header = StripeSignature::sign($payload, 'whsec_test', time());

        $this->call('POST', 'crewkit/stripe/webhook', [], [], [], [
            'HTTP_Stripe-Signature' => $header,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertOk();

        $team->refresh();
        $this->assertSame(TeamPlan::PRO, $team->plan);
        $this->assertSame('active', $team->billing_status);
        $this->assertSame(TeamPlan::PRO->maxUsers(), $team->max_users);
    }

    public function test_webhook_rejects_a_bad_signature(): void
    {
        Team::query()->create(['name' => 'Acme', 'stripe_customer_id' => 'cus_1']);

        $payload = json_encode(['type' => 'customer.subscription.updated', 'data' => ['object' => []]]);

        $this->call('POST', 'crewkit/stripe/webhook', [], [], [], [
            'HTTP_Stripe-Signature' => 't=1,v1=deadbeef',
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(400);
    }
}

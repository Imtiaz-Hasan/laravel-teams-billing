# Laravel Teams & Billing (Crewkit)

Teams, roles, invitations, Stripe-backed plans, and an audit log for multi-tenant Laravel apps.

Crewkit is the tenancy foundation for a SaaS: create teams, add members with roles, invite people by email,
check permissions, react to Stripe subscription changes, and keep an audit trail. Users are referenced by id,
so Crewkit works with any user model.

## Requirements

- PHP 8.2 or 8.3
- Laravel 11 or 12

## Install

```bash
composer require yourvendor/laravel-teams-billing
php artisan vendor:publish --tag=crewkit-migrations
php artisan migrate
```

## Teams, members, and roles

```php
use Crewkit\Facades\Crewkit;
use Crewkit\Enums\TeamRole;

$team = Crewkit::createTeam('Acme', ownerId: $user->id);

Crewkit::addMember($team->id, $otherUser->id, TeamRole::ADMIN);
Crewkit::roleOf($team->id, $otherUser->id);   // TeamRole::ADMIN
Crewkit::removeMember($team->id, $otherUser->id);
```

Roles are `owner`, `admin`, and `member`. Each maps to a set of permissions in `config/crewkit.php`, and
`can()` checks them:

```php
if (Crewkit::can($team->id, $user->id, 'members.manage')) {
    // ...
}
```

Add the optional trait to your user model for a `teams()` relation:

```php
use Crewkit\Concerns\HasTeams;

class User extends Authenticatable
{
    use HasTeams;
}
```

## Invitations

```php
$invite = Crewkit::invite($team->id, 'newcomer@example.com', TeamRole::MEMBER);
// email $invite->token as a link, then on acceptance:
Crewkit::acceptInvitation($invite->token, userId: $user->id);
```

Invitations carry a token and expiry; an accepted or expired invitation cannot be reused.

## Billing

Crewkit verifies Stripe webhooks (no SDK required) and updates the matching team's plan and status. Enable the
route with `CREWKIT_WEBHOOK_ENABLED=true`, set `CREWKIT_STRIPE_WEBHOOK_SECRET`, map your price ids to plans in
`config/crewkit.php`, and point Stripe at `/{prefix}/stripe/webhook`.

```php
'plans' => [
    'price_123' => 'pro',
    'price_456' => 'business',
],
```

When a subscription event arrives, the team matching `stripe_customer_id` has its `plan`, `max_users`, and
`billing_status` updated.

## Audit log

```php
Crewkit::audit('team.renamed', [
    'user_id' => $user->id,
    'team_id' => $team->id,
    'meta' => ['from' => 'Acme', 'to' => 'Acme Inc'],
]);
```

## Configuration

`config/crewkit.php` covers the role-to-permission map, invitation expiry, and billing (webhook secret,
tolerance, and price-to-plan mapping). Every secret reads from the environment.

## Testing

```bash
composer install
vendor/bin/phpunit
```

## License

MIT. See [LICENSE](LICENSE).

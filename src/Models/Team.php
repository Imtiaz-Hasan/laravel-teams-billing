<?php

namespace Crewkit\Models;

use Crewkit\Enums\TeamPlan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A team (tenant): its plan, billing state, members, and invitations. */
class Team extends Model
{
    protected $table = 'crewkit_teams';

    protected $fillable = [
        'name', 'plan', 'billing_status', 'max_users',
        'stripe_customer_id', 'stripe_subscription_id', 'trial_ends_at',
    ];

    protected $casts = [
        'plan' => TeamPlan::class,
        'max_users' => 'integer',
        'trial_ends_at' => 'datetime',
    ];

    protected $attributes = [
        'plan' => 'free',
    ];

    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }
}

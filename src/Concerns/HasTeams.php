<?php

namespace Crewkit\Concerns;

use Crewkit\Models\Team;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Optional convenience trait for the host User model: exposes the teams a user
 * belongs to, with the role on the pivot.
 */
trait HasTeams
{
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'crewkit_team_user', 'user_id', 'team_id')
            ->withPivot('role')
            ->withTimestamps();
    }
}

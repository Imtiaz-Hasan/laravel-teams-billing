<?php

namespace Crewkit\Models;

use Crewkit\Enums\TeamRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A user's membership of a team with a role. The user is referenced by id only, so
 * Crewkit does not depend on any particular user model.
 */
class TeamMembership extends Model
{
    protected $table = 'crewkit_team_user';

    protected $fillable = ['team_id', 'user_id', 'role'];

    protected $casts = [
        'role' => TeamRole::class,
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}

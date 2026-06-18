<?php

namespace Crewkit\Models;

use Crewkit\Enums\TeamRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A pending invitation for someone to join a team in a given role. */
class TeamInvitation extends Model
{
    protected $table = 'crewkit_team_invitations';

    protected $fillable = ['team_id', 'email', 'role', 'token', 'expires_at', 'accepted_at'];

    protected $casts = [
        'role' => TeamRole::class,
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && now()->greaterThan($this->expires_at);
    }

    public function isPending(): bool
    {
        return $this->accepted_at === null && ! $this->isExpired();
    }
}

<?php

namespace Crewkit;

use Crewkit\Enums\TeamRole;
use Crewkit\Models\AuditLog;
use Crewkit\Models\Team;
use Crewkit\Models\TeamInvitation;
use Crewkit\Models\TeamMembership;
use Illuminate\Support\Str;

/**
 * The entry point for multi-tenant teams: create teams, manage members and their
 * roles, invite people, check permissions, and write audit entries. Users are
 * referenced by id, so Crewkit stays independent of your user model.
 */
class Crewkit
{
    /** Create a team and add the owner. */
    public function createTeam(string $name, int|string $ownerId, array $attributes = []): Team
    {
        $team = Team::create(array_merge(['name' => $name], $attributes));

        $this->addMember($team->id, $ownerId, TeamRole::OWNER);

        return $team;
    }

    public function addMember(int $teamId, int|string $userId, TeamRole $role = TeamRole::MEMBER): TeamMembership
    {
        return TeamMembership::updateOrCreate(
            ['team_id' => $teamId, 'user_id' => $userId],
            ['role' => $role],
        );
    }

    public function removeMember(int $teamId, int|string $userId): void
    {
        TeamMembership::where('team_id', $teamId)->where('user_id', $userId)->delete();
    }

    public function roleOf(int $teamId, int|string $userId): ?TeamRole
    {
        return TeamMembership::where('team_id', $teamId)->where('user_id', $userId)->first()?->role;
    }

    /** Whether a user's role on a team grants the given permission. */
    public function can(int $teamId, int|string $userId, string $permission): bool
    {
        $role = $this->roleOf($teamId, $userId);
        if ($role === null) {
            return false;
        }

        $granted = (array) config('crewkit.permissions.'.$role->value, []);

        return in_array('*', $granted, true) || in_array($permission, $granted, true);
    }

    /** Create an invitation. The token is returned so you can email a link. */
    public function invite(int $teamId, string $email, TeamRole $role = TeamRole::MEMBER): TeamInvitation
    {
        return TeamInvitation::create([
            'team_id' => $teamId,
            'email' => $email,
            'role' => $role,
            'token' => Str::random(40),
            'expires_at' => now()->addDays((int) config('crewkit.invitations.expires_days', 14)),
        ]);
    }

    /** Accept an invitation by token, adding the user to the team. */
    public function acceptInvitation(string $token, int|string $userId): TeamMembership
    {
        $invitation = TeamInvitation::where('token', $token)->firstOrFail();

        if (! $invitation->isPending()) {
            throw new \RuntimeException('Crewkit: this invitation is no longer valid.');
        }

        $membership = $this->addMember($invitation->team_id, $userId, $invitation->role);
        $invitation->forceFill(['accepted_at' => now()])->save();

        return $membership;
    }

    /** Record an audit entry. */
    public function audit(string $action, array $context = []): AuditLog
    {
        return AuditLog::create([
            'user_id' => $context['user_id'] ?? null,
            'team_id' => $context['team_id'] ?? null,
            'action' => $action,
            'subject_type' => $context['subject_type'] ?? null,
            'subject_id' => $context['subject_id'] ?? null,
            'meta' => $context['meta'] ?? null,
        ]);
    }
}

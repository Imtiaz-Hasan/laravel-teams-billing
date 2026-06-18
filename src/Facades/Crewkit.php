<?php

namespace Crewkit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Crewkit\Models\Team createTeam(string $name, int|string $ownerId, array $attributes = [])
 * @method static \Crewkit\Models\TeamMembership addMember(int $teamId, int|string $userId, \Crewkit\Enums\TeamRole $role = \Crewkit\Enums\TeamRole::MEMBER)
 * @method static void removeMember(int $teamId, int|string $userId)
 * @method static ?\Crewkit\Enums\TeamRole roleOf(int $teamId, int|string $userId)
 * @method static bool can(int $teamId, int|string $userId, string $permission)
 * @method static \Crewkit\Models\TeamInvitation invite(int $teamId, string $email, \Crewkit\Enums\TeamRole $role = \Crewkit\Enums\TeamRole::MEMBER)
 * @method static \Crewkit\Models\TeamMembership acceptInvitation(string $token, int|string $userId)
 * @method static \Crewkit\Models\AuditLog audit(string $action, array $context = [])
 *
 * @see \Crewkit\Crewkit
 */
class Crewkit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Crewkit\Crewkit::class;
    }
}

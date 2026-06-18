<?php

namespace Crewkit\Tests;

use Crewkit\Enums\TeamRole;
use Crewkit\Facades\Crewkit;

class TeamsTest extends TestCase
{
    public function test_creating_a_team_adds_the_owner(): void
    {
        $team = Crewkit::createTeam('Acme', ownerId: 1);

        $this->assertSame('Acme', $team->name);
        $this->assertSame(TeamRole::OWNER, Crewkit::roleOf($team->id, 1));
    }

    public function test_members_can_be_added_and_removed(): void
    {
        $team = Crewkit::createTeam('Acme', 1);

        Crewkit::addMember($team->id, 2, TeamRole::MEMBER);
        $this->assertSame(TeamRole::MEMBER, Crewkit::roleOf($team->id, 2));

        Crewkit::removeMember($team->id, 2);
        $this->assertNull(Crewkit::roleOf($team->id, 2));
    }

    public function test_owner_can_do_everything_member_is_limited(): void
    {
        $team = Crewkit::createTeam('Acme', 1);
        Crewkit::addMember($team->id, 2, TeamRole::MEMBER);

        $this->assertTrue(Crewkit::can($team->id, 1, 'members.manage'));   // owner has *
        $this->assertTrue(Crewkit::can($team->id, 2, 'team.view'));        // member can view
        $this->assertFalse(Crewkit::can($team->id, 2, 'members.manage'));  // member cannot manage
        $this->assertFalse(Crewkit::can($team->id, 999, 'team.view'));     // non-member
    }

    public function test_audit_writes_an_entry(): void
    {
        $team = Crewkit::createTeam('Acme', 1);

        $log = Crewkit::audit('team.renamed', [
            'user_id' => 1,
            'team_id' => $team->id,
            'meta' => ['from' => 'Acme', 'to' => 'Acme Inc'],
        ]);

        $this->assertSame('team.renamed', $log->action);
        $this->assertSame('Acme', $log->meta['from']);
    }
}

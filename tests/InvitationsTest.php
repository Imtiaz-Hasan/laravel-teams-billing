<?php

namespace Crewkit\Tests;

use Crewkit\Enums\TeamRole;
use Crewkit\Facades\Crewkit;
use Crewkit\Models\TeamInvitation;
use RuntimeException;

class InvitationsTest extends TestCase
{
    public function test_inviting_and_accepting_adds_the_member(): void
    {
        $team = Crewkit::createTeam('Acme', 1);

        $invite = Crewkit::invite($team->id, 'new@b.test', TeamRole::ADMIN);
        $this->assertTrue($invite->isPending());

        Crewkit::acceptInvitation($invite->token, userId: 7);

        $this->assertSame(TeamRole::ADMIN, Crewkit::roleOf($team->id, 7));
        $this->assertNotNull($invite->fresh()->accepted_at);
    }

    public function test_an_accepted_invitation_cannot_be_reused(): void
    {
        $team = Crewkit::createTeam('Acme', 1);
        $invite = Crewkit::invite($team->id, 'x@b.test');
        Crewkit::acceptInvitation($invite->token, 7);

        $this->expectException(RuntimeException::class);
        Crewkit::acceptInvitation($invite->token, 8);
    }

    public function test_an_expired_invitation_is_not_pending(): void
    {
        $team = Crewkit::createTeam('Acme', 1);
        $invite = Crewkit::invite($team->id, 'x@b.test');
        $invite->forceFill(['expires_at' => now()->subDay()])->save();

        $this->assertFalse($invite->fresh()->isPending());

        $this->expectException(RuntimeException::class);
        Crewkit::acceptInvitation($invite->token, 7);
    }

    public function test_invitations_get_a_token_and_expiry(): void
    {
        $team = Crewkit::createTeam('Acme', 1);
        $invite = Crewkit::invite($team->id, 'x@b.test');

        $this->assertNotEmpty($invite->token);
        $this->assertNotNull($invite->expires_at);
        $this->assertSame(1, TeamInvitation::count());
    }
}

<?php

namespace Crewkit\Enums;

/** A member's role within a team. */
enum TeamRole: string
{
    case OWNER = 'owner';
    case ADMIN = 'admin';
    case MEMBER = 'member';

    /** Higher rank outranks lower. Useful for "can manage" checks. */
    public function rank(): int
    {
        return match ($this) {
            self::OWNER => 3,
            self::ADMIN => 2,
            self::MEMBER => 1,
        };
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

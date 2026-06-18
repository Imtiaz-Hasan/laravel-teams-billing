<?php

namespace Crewkit\Enums;

/** A team's subscription plan. */
enum TeamPlan: string
{
    case FREE = 'free';
    case PRO = 'pro';
    case BUSINESS = 'business';

    /** The seat limit for the plan. */
    public function maxUsers(): int
    {
        return match ($this) {
            self::FREE => 2,
            self::PRO => 10,
            self::BUSINESS => 100,
        };
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

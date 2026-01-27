<?php
namespace App\Systems;

use App\Entities\Entity;

final class CombatResult
{
    /**
     * @param string[] $messages
     */
    public function __construct(
        public readonly Entity $attacker,
        public readonly Entity $defender,
        public readonly string $strategyName,
        public readonly int $rawDamage,
        public readonly int $finalDamage,
        public readonly int $defenderHpBefore,
        public readonly int $defenderHpAfter,
        public readonly bool $defenderKilled,
        public readonly int $expGained = 0,
        public readonly array $messages = [],
    ) {}
}

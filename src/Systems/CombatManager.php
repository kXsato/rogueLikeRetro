<?php
namespace App\Systems;

use App\Entities\Entity;

final class CombatManager
{
    private CombatResolver $resolver;
    private IAttackStrategy $defaultStrategy;

    public function __construct(?CombatResolver $resolver = null, ?IAttackStrategy $defaultStrategy = null)
    {
        $this->resolver = $resolver ?? new CombatResolver();
        $this->defaultStrategy = $defaultStrategy ?? new BasicAttackStrategy();
    }

    public function resolveAttack(Entity $attacker, Entity $defender, ?IAttackStrategy $strategy = null, int $day = 1): CombatResult
    {
        $strategy = $strategy ?? $this->defaultStrategy;
        return $this->resolver->resolve($attacker, $defender, $strategy, $day);
    }
}


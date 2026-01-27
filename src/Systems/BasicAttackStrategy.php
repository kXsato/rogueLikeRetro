<?php
namespace App\Systems;

use App\Entities\Entity;

/**
 * Stratégie par défaut: dégâts = $attacker->damage
 */
final class BasicAttackStrategy implements IAttackStrategy
{
    public function getName(): string
    {
        return 'basic';
    }

    public function computeBaseDamage(Entity $attacker, Entity $defender): int
    {
        return max(0, (int) $attacker->damage);
    }
}


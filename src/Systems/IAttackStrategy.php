<?php
namespace App\Systems;

use App\Entities\Entity;

interface IAttackStrategy
{
    public function getName(): string;

    /**
     * Retourne les dégâts "bruts" avant mitigation (armure, résistances, etc).
     */
    public function computeBaseDamage(Entity $attacker, Entity $defender): int;
}


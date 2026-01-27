<?php

namespace App\Strategies;

use App\Entities\Entity;
use App\Managers\CombatResult;

interface IAttackStrategy {
    /**
     * Calcule le résultat d'une attaque entre un attaquant et un défenseur.
     * * @param Entity $attacker L'entité qui porte le coup
     * @param Entity $defender L'entité qui subit l'attaque
     * @return CombatResult Objet contenant les dégâts finaux et les messages
     */
    public function calculateAttack(Entity $attacker, Entity $defender): CombatResult;
}
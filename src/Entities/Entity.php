<?php
namespace App\Entities;

use App\Core\Position;

abstract class Entity {
    /**
     * On définit les propriétés de base présentes sur ton diagramme.
     */
    public function __construct(
        public Position $pos,
        public string $name,
        public string $symbol,
        public int $hp,
        public int $armor = 0,
        public int $lvl = 1,
        public int $speed = 1,
        public int $damage = 5,
        public int $exp = 0
        
    ) {}

    // Les méthodes de combat (resolveAttack, etc.) seront liées 
    // au CombatManager plus
    public function isAlive(): bool {
        return $this->hp > 0;
    }

}

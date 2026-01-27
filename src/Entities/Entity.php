<?php
namespace App\Entities;

use App\Core\Position;

abstract class Entity {
    public int $maxHp; // Pour gérer le soin sans dépasser le max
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
        
    ) {
        $this->maxHp = $hp; // Pour gérer le soin sans dépasser le max
    }

    // Les méthodes de combat (resolveAttack, etc.) seront liées 
    // au CombatManager plus
    public function isAlive(): bool {
        return $this->hp > 0;
    }
    
    /**
     * Permet de soigner l'entité sans dépasser le plafond
     */
    public function heal(int $amount): void {
        $this->hp += $amount;
        if ($this->hp > $this->maxHp) {
            $this->hp = $this->maxHp;
        }
    }

    public function addArmor(int $amount): void {
        $this->armor += $amount;
    }
    
    public function addSpeed(int $amount): void {
        $this->speed += $amount;
    }
    
    public function addDamage(int $amount): void {
        $this->damage += $amount;
    }

}

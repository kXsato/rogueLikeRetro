<?php

namespace App\Entities;

use App\Core\Position;
use App\Strategies\IMonsterMoveStrategy;
use App\Strategies\IAttackStrategy;

class Monster extends Entity {
    // Stratégies injectées pour définir le comportement
    private IMonsterMoveStrategy $moveStrategy;
    private IAttackStrategy $attackStrategy;

    public function __construct(
        Position $pos,
        string $name,
        string $symbol,
        int $hp,
        int $damage,
        IMonsterMoveStrategy $moveStrategy,
        // IAttackStrategy $attackStrategy
    ) {
        // On appelle le constructeur parent d'Entity
        parent::__construct(
            pos: $pos,
            name: $name,
            symbol: $symbol,
            hp: $hp
        );

        $this->damage = $damage;
        $this->moveStrategy = $moveStrategy;
        // $this->attackStrategy = $attackStrategy;
    }

    /**
     * Le monstre décide de son mouvement en utilisant sa stratégie.
     */
    public function performMove(Player $player, $map): void {
        $this->moveStrategy->walkTowardPlayer($this, $player, $map);
    }

    /**
     * Accesseur pour que le CombatResolver puisse utiliser la stratégie d'attaque.
     */
    public function getAttackStrategy(): IAttackStrategy {
        return $this->attackStrategy;
    }

    /**
     * Permet de changer le comportement d'attaque dynamiquement (ex: enragé)
     */
    public function setAttackStrategy(IAttackStrategy $strategy): void {
        $this->attackStrategy = $strategy;
    }
    
    public function getMoveStrategy(): IMonsterMoveStrategy {
    return $this->moveStrategy;
}
}
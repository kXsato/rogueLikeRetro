<?php

namespace App\Factories;

use App\Entities\Monster;
use App\Core\Position;
use App\Strategies\DijkstraMoveStrategy;
use App\Strategies\RandomMoveStrategy;
// use App\Strategies\BasicAttackStrategy;

class MonsterFactory {
    /**
     * Crée un monstre spécifique selon un type et un niveau
     */
    public function createMonster(string $type, Position $pos, int $level = 1): Monster {
        return match (strtolower($type)) {
            'slime' => new Monster(
                $pos,
                "Slime visqueux",
                "s",
                10 * $level,
                2 * $level,
                new RandomMoveStrategy(), // Le slime erre au hasard
                // new BasicAttackStrategy()
            ),
            'orc' => new Monster(
                $pos,
                "Orc Guerrier",
                "O",
                30 * $level,
                8 * $level,
                new DijkstraMoveStrategy(), // L'orc traque intelligemment
                // new BasicAttackStrategy()
            ),
            default => throw new \InvalidArgumentException("Type de monstre inconnu : $type")
        };
    }

    /**
     * Génère un monstre aléatoire pour peupler la carte
     */
    public function createRandomMonster(Position $pos, int $level): Monster {
        $types = ['slime', 'orc'];
        return $this->createMonster($types[array_rand($types)], $pos, $level);
    }
}
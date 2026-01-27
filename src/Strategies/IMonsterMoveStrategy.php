<?php

namespace App\Strategies;

use App\Entities\Monster;
use App\Entities\Player;
use App\World\Map;

interface IMonsterMoveStrategy {
    /**
     * Déplace le monstre vers la position du joueur (Pathfinding).
     */
    public function walkTowardPlayer(Monster $monster, Player $player, Map $map): void;

    /**
     * Déplace le monstre de manière erratique sur la carte.
     */
    public function randomMove(Monster $monster, Map $map): void;
}
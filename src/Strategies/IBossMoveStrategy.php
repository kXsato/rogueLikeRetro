<?php

namespace App\Strategies;

use App\Entities\Monster;
use App\Entities\Player;
use App\World\Map;

interface IBossMoveStrategy extends IMonsterMoveStrategy{
    /**
     * Cette méthode sera le point d'entrée principal appelé par le Boss.
     * Elle décidera d'utiliser Dijkstra ou le mouvement aléatoire.
     */
    public function performMove(Monster $monster, Player $player, Map $map, int $currentTurn): void;
}
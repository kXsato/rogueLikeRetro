<?php
namespace App\Strategies;

use App\Entities\Player;
use App\World\Map;

interface IPlayerMoveStrategy {
    /**
     * @param string $direction 'z', 'q', 's', 'd'
     */
    public function move(Player $player, string $direction, Map $map): void;
}
<?php
namespace App\Entity\Strategies;

use App\Entity\Player;
use App\World\Map;

interface IPlayerStrategy {
    /**
     * @param string $direction 'z', 'q', 's', 'd'
     */
    public function move(Player $player, string $direction, Map $map): void;
}
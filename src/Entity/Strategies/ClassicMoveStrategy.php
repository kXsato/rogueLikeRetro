<?php
namespace App\Entity\Strategies;

use App\Entity\Player;
use App\World\Map;
use App\Core\Position;

class ClassicMoveStrategy implements IPlayerStrategy {
    public function move(Player $player, string $direction, Map $map): void {
        $dx = 0; $dy = 0;

        switch ($direction) {
            case 'z': $dy = -1; break;
            case 's': $dy = 1; break;
            case 'q': $dx = -1; break;
            case 'd': $dx = 1; break;
        }

        $newPos = new Position($player->pos->x + $dx, $player->pos->y + $dy);

        // Utilisation de la méthode isWalkable définie dans ton diagramme
        if ($map->isWalkable($newPos)) {
            $player->pos = $newPos;
        }
    }
}
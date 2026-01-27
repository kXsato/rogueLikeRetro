<?php

namespace App\Strategies;

use App\Entities\Monster;
use App\Entities\Player;
use App\World\Map;
use App\Core\Position;

class RandomMoveStrategy implements IMonsterMoveStrategy {

    /**
     * Pour un monstre "aléatoire", même s'il essaie de marcher vers le joueur,
     * il garde un comportement imprévisible ou erratique.
     */
    public function walkTowardPlayer(Monster $monster, Player $player, Map $map): void {
        // Un monstre aléatoire a, par exemple, 30% de chance de bouger intelligemment
        // et 70% de chance de bouger n'importe où.
        if (rand(1, 100) <= 30) {
            $this->moveCloser($monster, $player, $map);
        } else {
            $this->randomMove($monster, $map);
        }
    }

    /**
     * Déplacement purement aléatoire dans les 4 directions cardinales.
     */
    public function randomMove(Monster $monster, Map $map): void {
        $directions = [
            [0, 1],  // Bas
            [0, -1], // Haut
            [1, 0],  // Droite
            [-1, 0], // Gauche
            [0, 0]   // Attendre (optionnel)
        ];

        // On mélange les directions pour en tester une au hasard
        shuffle($directions);

        foreach ($directions as [$dx, $dy]) {
            $newPos = new Position($monster->pos->x + $dx, $monster->pos->y + $dy);

            if ($map->isWalkable($newPos)) {
                $monster->pos->x = $newPos->x;
                $monster->pos->y = $newPos->y;
                return; // Mouvement effectué, on s'arrête
            }
        }
    }

    /**
     * Logique simplifiée pour se rapprocher sans Dijkstra (ligne droite)
     */
    private function moveCloser(Monster $monster, Player $player, Map $map): void {
        $dx = $player->pos->x <=> $monster->pos->x; // Retourne -1, 0 ou 1
        $dy = $player->pos->y <=> $monster->pos->y;

        // On essaie de bouger soit en X soit en Y
        $moveX = new Position($monster->pos->x + $dx, $monster->pos->y);
        if ($dx !== 0 && $map->isWalkable($moveX)) {
            $monster->pos->x = $moveX->x;
            return;
        }

        $moveY = new Position($monster->pos->x, $monster->pos->y + $dy);
        if ($dy !== 0 && $map->isWalkable($moveY)) {
            $monster->pos->y = $moveY->y;
        }
    }
}
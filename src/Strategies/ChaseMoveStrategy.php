<?php

namespace App\Strategies;

use App\Entities\Monster;
use App\Entities\Player;
use App\Entities\Boss;
use App\World\Map;
use App\Core\Position;

class ChaseMoveStrategy implements IBossMoveStrategy {

    public function performMove(Monster $monster, Player $player, Map $map, int $currentTurn): void {
        // Sécurité : on s'assure que c'est bien un Boss pour accéder à ses compteurs
        if (!$monster instanceof Boss) {
            return;
        }

        // RÈGLE 0 : Sommeil post-fuite du joueur
        if ($monster->isCurrentlySleeping()) {
            $monster->decrementSleep();
            return; // Le boss dort, il ne bouge pas
        }

        // RÈGLE 1 : Sommeil au démarrage (X premières heures / ticks)
        if ($currentTurn < $monster->initialIdleTicks) {
            $this->randomMove($monster, $map);
            return;
        }

        // RÈGLE 2 : Alternance Chasse / Errance (Survie du joueur)
        if ($monster->isCurrentlyInRandomPhase()) {
            $this->randomMove($monster, $map);
            $monster->decrementRandomPhase();
        } else {
            $this->walkTowardPlayer($monster, $player, $map);
            $monster->incrementHuntStep();

            if ($monster->shouldStartRandomPhase()) {
                $monster->startRandomPhase();
            }
        }
    }

    public function walkTowardPlayer(Monster $monster, Player $player, Map $map): void {
        // Ici, on implémente le Dijkstra pour trouver le prochain pas vers le Player
        $nextPos = $this->calculateDijkstra($monster->pos, $player->pos, $map);
        
        if ($nextPos && $map->isWalkable($nextPos)) {
            $monster->pos = $nextPos;
        }
    }

    public function randomMove(Monster $monster, Map $map): void {
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];
        shuffle($directions);

        foreach ($directions as $dir) {
            $testPos = new Position($monster->pos->x + $dir[0], $monster->pos->y + $dir[1]);
            if ($map->isWalkable($testPos)) {
                $monster->pos = $testPos;
                break;
            }
        }
    }

    private function calculateDijkstra(Position $start, Position $target, Map $map): ?Position {
        // Algorithme de recherche du chemin le plus court
        // Pour l'instant, un simple mouvement vers la cible :
        $nextX = $start->x + ($target->x <=> $start->x);
        $nextY = $start->y + ($target->y <=> $start->y);
        
        return new Position($nextX, $nextY);
    }
}
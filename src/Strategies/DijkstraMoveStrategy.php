<?php

namespace App\Strategies;

use App\Entities\Monster;
use App\Entities\Player;
use App\World\Map;
use App\Core\Position;

class DijkstraMoveStrategy implements IMonsterMoveStrategy {
    
    public function walkTowardPlayer(Monster $monster, Player $player, Map $map): void {
        $start = $monster->pos;
        $target = $player->pos;

        $path = $this->findPath($start, $target, $map);

        // Si un chemin est trouvé, on prend la première étape après la position actuelle
        if (count($path) > 1) {
            $nextStep = $path[1];
            $monster->pos->x = $nextStep->x;
            $monster->pos->y = $nextStep->y;
        }
    }

    private function findPath(Position $start, Position $target, Map $map): array {
        $distances = [];
        $previous = [];
        $queue = new \SplPriorityQueue();

        // Initialisation
        $distances["{$start->x},{$start->y}"] = 0;
        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $current = $queue->extract();

            if ($current->equals($target)) {
                return $this->reconstructPath($previous, $current);
            }

            foreach ($this->getNeighbors($current, $map) as $neighbor) {
                $alt = $distances["{$current->x},{$current->y}"] + 1;
                $key = "{$neighbor->x},{$neighbor->y}";

                if (!isset($distances[$key]) || $alt < $distances[$key]) {
                    $distances[$key] = $alt;
                    $previous[$key] = $current;
                    // Priorité négative car SplPriorityQueue sort le plus grand en premier
                    $queue->insert($neighbor, -$alt);
                }
            }
        }
        return []; // Aucun chemin trouvé
    }

    private function getNeighbors(Position $pos, Map $map): array {
        $neighbors = [];
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];

        foreach ($directions as [$dx, $dy]) {
            $newPos = new Position($pos->x + $dx, $pos->y + $dy);
            if ($map->isWalkable($newPos)) {
                $neighbors[] = $newPos;
            }
        }
        return $neighbors;
    }

    private function reconstructPath(array $previous, Position $current): array {
        $path = [$current];
        while (isset($previous["{$current->x},{$current->y}"])) {
            $current = $previous["{$current->x},{$current->y}"];
            array_unshift($path, $current);
        }
        return $path;
    }

    public function randomMove(Monster $monster, Map $map): void {
        // Logique simplifiée pour le mouvement aléatoire si Dijkstra échoue
    }
}
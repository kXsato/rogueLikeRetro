<?php

namespace App\Managers;

use App\Core\GameWorld;
use App\Systems\CombatManager;

class TimeManager {
    private int $turnCount = 0;
    
    /**
     * Garde une trace du dernier jour pour lequel les événements
     * (comme le spawn des Boss) ont été déclenchés.
     */
    private int $lastProcessedDay = 1;

    public function currentTick() : int {
        return $this->turnCount;
    }

    /**
     * 24 ticks = 1 jour.
     */
    public function currentDay(): int {
        return 1 + intdiv($this->turnCount, 24);
    }

    public function currentHour(): int {
        return $this->turnCount % 24;
    }

    /**
     * Vérifie si le jour vient de changer.
     * Retourne true une seule fois au passage à un nouveau jour.
     */
    public function hasDayChanged(): bool {
        $currentDay = $this->currentDay();

        if ($currentDay > $this->lastProcessedDay) {
            $this->lastProcessedDay = $currentDay;
            return true;
        }

        return false;
    }

    /**
     * Cette méthode est appelée après chaque action valide du joueur.
     */
    public function nextTurn(GameWorld $world): void {
        $this->turnCount++;

        // 1. Faire bouger tous les monstres
        foreach ($world->monsters as $monster) {
            if ($monster->hp > 0) {
                // Utilise la stratégie définie (Dijkstra pour le Boss, Random pour les autres)
                $monster->performMove($world->player, $world->map);

                if ($monster->pos->x === $world->player->pos->x
                    && $monster->pos->y === $world->player->pos->y
                    && isset($world->combatManager)
                ) {
                    $result = $world->combatManager->resolveAttack($monster, $world->player, day: $this->currentDay());

                    foreach ($result->messages as $msg) {
                        echo $msg . PHP_EOL;
                    }
                }
            }
        }
    }
}
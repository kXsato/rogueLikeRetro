<?php

namespace App\Managers;

use App\Core\GameWorld;
use App\Systems\CombatManager;

class TimeManager {
    private int $turnCount = 0;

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
     * Cette méthode est appelée après chaque action valide du joueur.
     */
    public function nextTurn(GameWorld $world): void {
        $this->turnCount++;

        // 1. Faire bouger tous les monstres
        foreach ($world->monsters as $monster) {
            // On vérifie si le monstre est encore en vie avant de le faire agir
            if ($monster->hp > 0) {
                $monster->performMove($world->player, $world->map);

                // Si après son mouvement il est sur le joueur, il attaque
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

        // 2. Optionnel : Gérer la régénération du joueur ou les effets de poison, etc.
    }

}
<?php

namespace App\Managers;

use App\Core\GameWorld;

class TimeManager {
    private int $turnCount = 0;

    public function currentTick() : int {
        return $this->turnCount;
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
            }
        }

        // 2. Optionnel : Gérer la régénération du joueur ou les effets de poison, etc.
    }

}
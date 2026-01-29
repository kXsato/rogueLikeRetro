<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Core\Position;
use App\Entities\Monster;
use App\World\LevelManager; // Nécessaire pour appeler placeBoss

class ExplorationState implements State {
    
    public function enter(Game $game, GameWorld $world, $payload = null): void {}
    public function exit(Game $game, GameWorld $world): void {}

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $rawInput = $event;
        $input = strtolower(trim($event));
        
        if ($rawInput === "\x1b") {
            exit("\nPartie terminée.\n");
        }

        $moved = false;
        $newPos = clone $world->player->pos;

        switch ($input) {
            case 'z': $newPos->y--; $moved = true; break;
            case 's': $newPos->y++; $moved = true; break;
            case 'q': $newPos->x--; $moved = true; break;
            case 'd': $newPos->x++; $moved = true; break;
        }

        if ($moved) {
            $targetMonster = null;
            foreach ($world->monsters as $monster) {
                if ($monster->pos->equals($newPos) && $monster->isAlive()) {
                    $targetMonster = $monster;
                    break;
                }
            }

            if ($targetMonster !== null) {
                $game->pushState(new CombatState($targetMonster), $targetMonster);
            } elseif ($world->isWalkable($newPos)) {
                $world->player->pos = $newPos;

                // Le temps avance, ce qui peut déclencher un changement de jour
                $world->timeManager->nextTurn($world, $game);
            }
        }
        
        // Vérification des états après mouvement
        if ($world->player->hp <= 0) {
            $game->pushState(new \App\States\GameOverState(), $world);
            return;
        }

        foreach ($world->items as $item) {
            if ($world->player->pos->equals($item->pos)) {
                $game->pushState(new PickItemState(), $item);
                return; 
            }
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
    // --- LOGIQUE DE CHANGEMENT DE JOUR ---
    // On vérifie si le TimeManager signale un nouveau jour
    if ($world->timeManager->hasDayChanged()) {
        $currentDay = $world->timeManager->currentDay();
        
        // On utilise l'antislash ou l'import pour LevelManager
        $levelManager = \App\World\LevelManager::getInstance();

        // On demande au LevelManager de générer les boss du jour sur la map ACTUELLE
        $newBosses = $levelManager->placeBoss($world->map, $currentDay);

        if (!empty($newBosses)) {
            // On injecte le/les boss dans la liste des monstres sans vider les autres
            $world->monsters = array_merge($world->monsters, $newBosses);
        }
    }

    // IMPORTANT : On retire la boucle foreach ($world->monsters as $monster) d'ici !
    // Le mouvement des monstres est déjà géré par $world->timeManager->nextTurn($world)
    // qui est appelé dans ton handleInput.
}

    public function render(GameWorld $world): void {
        $output = "\033[H\033[2J"; 
        
        $day = $world->timeManager->currentDay();
        $tick = $world->timeManager->currentTick();
        
        $output .= "=== EXPLORATION - Jour {$day} - Heure: {$tick}h00 ===\n\n";
        $output .= $world->map->getFullFrame($world->player, $world->monsters, $world->items);
        
        $output .= "\n--------------------------------";
        $output .= "\nHP: {$world->player->hp}/{$world->player->maxHp} | POS: {$world->player->pos->x},{$world->player->pos->y}";
        $output .= "\n[ZQSD] Bouger | [Shift+Q] Quitter\n";

        echo $output;
    }
}
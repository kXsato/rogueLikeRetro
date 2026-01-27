<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;

class ExplorationState implements State {
    
    public function enter(Game $game, GameWorld $world, $payload = null): void {}
    public function exit(Game $game, GameWorld $world): void {}

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower($event);
        $moved = false;
        $newPos = clone $world->player->pos;

        // Déterminer la nouvelle position selon l'input
        switch (strtolower($input)) {
            case 'z': $newPos->y--; $moved = true; break;
            case 's': $newPos->y++; $moved = true; break;
            case 'q': $newPos->x--; $moved = true; break;
            case 'd': $newPos->x++; $moved = true; break;
        }
        foreach ($world->items as $item) {
            if ($world->player->pos->equals($item->pos)) {
                // On change d'état en passant l'item dans le payload
                $world->pushState(new PickItemState(), $game, $item);
                return;
            }
        }

        // Si le joueur a tenté de bouger
        if ($moved) {
            if ($world->map->isWalkable($newPos)) {
                $world->player->pos = $newPos;

                
                // --- C'EST ICI QU'ON DÉCLENCHE LE TEMPS ---
                // Le joueur a agi, donc les monstres agissent
                $world->timeManager->nextTurn($world);
            }
        }
        foreach ($world->items as $item) {
            if ($world->player->pos->equals($item->pos)) {
                // On "empile" l'état de ramassage
                $world->pushState(new PickItemState($item), $game);
                return; // On arrête l'update de l'exploration ici
            }
        }
    }

    // public function update(Game $game, GameWorld $world, int $dt): void {
    //     $world->timeManager->update();
    // }
        public function update(Game $game, GameWorld $world, int $dt): void {
        // On délègue la mise à jour de la simulation au monde
        // $world->update($game, $dt);
    }

    public function render(GameWorld $world): void {
        // 1. Initialisation du buffer avec le code de nettoyage d'écran
        $output = "\033[H\033[2J"; 
        
        // 2. Construction de l'image du jeu en mémoire
        $output .= "=== EXPLORATION - Tick: {$world->timeManager->currentTick()} ===\n\n";
        $output .= $world->map->getFullFrame($world->player, $world->monsters, $world->items);
        
        $output .= "\n--------------------------------";
        $output .= "\nHP: {$world->player->hp} | POS: {$world->player->pos->x},{$world->player->pos->y}";
        $output .= "\n[ZQSD] Bouger | [Q] Quitter\n";

        // 3. Affichage atomique (un seul appel système)
        echo $output;
    }
}

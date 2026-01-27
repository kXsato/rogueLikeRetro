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
        if (in_array($input, ['z', 'q', 's', 'd'])) {
            // Le joueur bouge en utilisant la map du monde
            $world->player->executeMove($input, $world->map);
        } // Interaction avec le MOTEUR (changement d'état)
        // if ($input === 'm') {
        //     // $game->pushState(new MenuState()); // TODO: État menu
        // }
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
        // {$world->timeManager->currentTick} 
        $output .= "=== EXPLORATION - Tick: ===\n\n";
        $output .= $world->map->getFullFrame($world->player, $world->monsters );
        
        $output .= "\n--------------------------------";
        $output .= "\nHP: {$world->player->hp} | POS: {$world->player->pos->x},{$world->player->pos->y}";
        $output .= "\n[ZQSD] Bouger | [Q] Quitter\n";

        // 3. Affichage atomique (un seul appel système)
        echo $output;
    }
}

<?php

namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;

class GameMenuState implements State {
    
    public function enter(Game $game, $manager, $payload = null): void {
        // Rien de spécial à l'initialisation
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
        // On peut imaginer une petite animation de curseur ici
    }

    public function render(GameWorld $world): void {
        echo "\033[H\033[J"; // Nettoyage
        echo "========================================\n";
        echo "          MON SUPER RPG PHP             \n";
        echo "========================================\n\n";
        
        echo "  [1] Nouvelle Partie\n";
        echo "  [Shift+Q] Quitter\n\n";
        
        echo "  > Votre choix : ";
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));

        switch ($input) {
            case '1':
                $game->pushState(new IntroductionState());
                break;
            // Shift+Q (touche Q majuscule) est géré dans Game::run() pour quitter
        }
    }

    public function exit(Game $game, GameWorld $world): void {
        echo "\nLancement de l'aventure...\n";
        usleep(500000); // Petit délai pour le feeling
    }
}
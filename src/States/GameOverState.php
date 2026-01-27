<?php

namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;

class GameOverState implements State {
    private int $daysSurvived = 0;
    private int $hoursSurvived = 0;
    private string $message = "";

    /**
     * On reçoit le nombre de jours via le payload
     */
    public function enter(Game $game, $manager, $payload = null): void {
        $this->daysSurvived = $payload->currentDay();
        $this->hoursSurvived = $payload->currentHour();
        $this->message = "Félicitations ! Vous avez survécu " . $this->daysSurvived . " jours et " . $this->hoursSurvived . " heures.";
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
        // Pas de logique de simulation nécessaire ici
    }

    public function render(GameWorld $world): void {
        echo "\033[H\033[J"; // Nettoyage de l'écran
        echo "========================================\n";
        echo "             FIN DE PARTIE              \n";
        echo "========================================\n\n";
        
        echo "  " . $this->message . "\n\n";
        
        echo "  Voulez-vous relancer une partie ? (O/N)\n";
        echo "  > ";
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));

        if ($input === 'o') {
            // Logique de redémarrage : 
            // 1. On réinitialise le monde (HP, Position, Items)
            // $world->reset(); 
            // 2. On revient à l'état d'exploration
            // Note: On utilise popState ou changeState selon ton StateManager
            // $game->stateManager->popState(); 
        } elseif ($input === 'n') {
            // On quitte le jeu
            exit("\nMerci d'avoir joué !\n");
        }
    }

    public function exit(Game $game, GameWorld $world): void {
        // Nettoyage avant de recommencer
    }
}
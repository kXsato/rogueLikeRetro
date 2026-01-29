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
        $this->daysSurvived = $payload->timeManager->currentDay();
        $this->hoursSurvived = $payload->timeManager->currentHour();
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
       // 1. On crée un monde totalement neuf (nouvelle map, nouveaux items/monstres)
        $newWorld = new GameWorld();
        
        // 2. On injecte ce nouveau monde dans le moteur de jeu
        $game->setWorld($newWorld);

        // 3. On bascule sur le menu principal ou l'exploration
        // Le prochain état utilisera automatiquement le nouveau world
        $game->changeState(new GameMenuState());
    } elseif ($input === 'n') {
        // On quitte proprement
        echo "\nMerci d'avoir joué ! À bientôt.\n";
        exit(0);
    }
}

    public function exit(Game $game, GameWorld $world): void {
        // Nettoyage avant de recommencer
    }
   
}
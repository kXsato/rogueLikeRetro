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
        $daysSurvived = $payload->timeManager->currentDay();
        $hoursSurvived = $payload->timeManager->currentHour();
        $this ->playCinematic($daysSurvived,$hoursSurvived);
        $this->message = "Félicitations ! Vous avez survécu " . $this->daysSurvived . " jours et " . $this->hoursSurvived . " heures.";
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
        // Pas de logique de simulation nécessaire ici
    }

    private function playCinematic($daysSurvived, $hoursSurvived): void{
        $red = "\033[0;31m";
    $brightRed = "\033[1;31m";
    $white = "\033[1;37m";
    $dim = "\033[2;37m";
    $reset = "\033[0m";

    echo "\033[2J\033[H"; // Clear screen
    
    echo $brightRed . "!!! ALERTE : NOYAU CRITIQUE BRISÉ !!!" . $reset . PHP_EOL;
    usleep(500000);
    echo $red . "ÉCHEC DE LA SYNCHRONISATION... PERTE DE DONNÉES EN COURS." . $reset . PHP_EOL;
    usleep(800000);
    
    echo "\n" . $white . "--- RAPPORT D'ARCHIVAGE : DÉTENU_77-B ---" . $reset . PHP_EOL;
    echo $dim . "L'Architecte a terminé l'analyse de votre cycle." . $reset . PHP_EOL;
    
    // Affichage des statistiques de survie
    echo "\n" . $white . "DURÉE DE L'ACTIVITÉ :" . $reset . PHP_EOL;
    echo $brightRed . " > " . $daysSurvived . " JOUR(S)" . $reset . PHP_EOL;
    echo $brightRed . " > " . $$hoursSurvived . " HEURE(S)" . $reset . PHP_EOL;
    
    echo "\n" . $dim . "Statut : " . $white . "NON-RECYCLABLE" . $reset . PHP_EOL;
    echo $dim . "Verdict : " . $white . "FORMATAGE INTÉGRAL EFFECTUÉ" . $reset . PHP_EOL;
    
    echo "\n" . $brightRed . "--- LIBERTÉ OBTENUE PAR L'EFFACEMENT ---" . $reset . PHP_EOL;
    
    usleep(1000000);
    echo "\n" . $white . "Appuyez sur [ENTRÉE] pour réinitialiser le système..." . $reset . PHP_EOL;
    }

    public function render(GameWorld $world): void {
    
    }

   public function handleInput(Game $game, GameWorld $world, string $event): void {
    $input = strtolower(trim($event));

        // Si l'entrée est vide (juste Entrée), on passe à l'exploration
        if ($input === "") {
             $newWorld = new GameWorld();
        
            // 2. On injecte ce nouveau monde dans le moteur de jeu
            $game->setWorld($newWorld);

            // 3. On bascule sur le menu principal ou l'exploration
            // Le prochain état utilisera automatiquement le nouveau world
            $game->changeState(new GameMenuState());
        }
}

    public function exit(Game $game, GameWorld $world): void {
        // Nettoyage avant de recommencer
    }
   
}
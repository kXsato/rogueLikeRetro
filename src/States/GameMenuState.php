<?php

namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;

class GameMenuState implements State {
    
    // Constantes de style pour la cohérence POO
    private const CLR_BOSS   = "\033[1;35m"; // Magenta
    private const CLR_PLAYER = "\033[1;33m"; // Jaune
    private const CLR_DIM    = "\033[2;37m"; // Gris sombre
    private const CLR_RESET  = "\033[0m";

    public function enter(Game $game, $manager, $payload = null): void {
        // Initialisation logicielle
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
        // Animation de curseur éventuelle
    }

    public function render(GameWorld $world): void {
        echo "\033[H\033[J"; // Nettoyage de l'écran

        // Titre en ASCII Art
        echo self::CLR_BOSS . " __________________________________________" . PHP_EOL;
        echo "    ___           ___           ___     " . PHP_EOL;
        echo "   /  /\         /__/\         /  /\    " . PHP_EOL;
        echo "  /  /:/_        \  \:\       /  /::\   " . PHP_EOL;
        echo " /  /:/ /\        \__\:\     /  /:/\:\  " . PHP_EOL;
        echo "/  /:/ /:/_   ___ /  /::\   /  /:/~/::\ " . PHP_EOL;
        echo "(___/:/ /:/ /\ /__/\:/:/   /__/:/ /:/\:\\" . PHP_EOL;
        echo " \  \:\/:/ /:/ \  \::/     \  \:\/:/__\/" . PHP_EOL;
        echo "  \  \::/ /:/   \  \:\      \  \::/     " . PHP_EOL;
        echo "   \  \:\/:/     \  \:\      \  \:\     " . PHP_EOL;
        echo "    \  \::/       \__\/       \  \:\    " . PHP_EOL;
        echo "     \__\/                     \__\/    " . PHP_EOL;
        echo " __________________________ v.1.0 _ 0xDEAD " . self::CLR_RESET . PHP_EOL . PHP_EOL;

        // Options en Français
        echo "  [" . self::CLR_PLAYER . "1" . self::CLR_RESET . "] INITIALISER_SESSION (Jouer)" . PHP_EOL;
        echo "  [" . self::CLR_PLAYER . "Q" . self::CLR_RESET . "] ARRÊTER_PROCESSUS   (Quitter)" . PHP_EOL . PHP_EOL;

        // État du système
        echo self::CLR_DIM . "  STATUT : MÉMOIRE_CORROMPUE" . PHP_EOL;
        echo "  ACCÈS   : AUTORISÉ_ALPHA" . self::CLR_RESET . PHP_EOL . PHP_EOL;

        echo "  > _ENTRER_COMMANDE : ";
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));

        switch ($input) {
            case '1':
                $game->pushState(new IntroductionState());
                break;
            case 'q':
                exit; 
        }
    }

    public function exit(Game $game, GameWorld $world): void {
        // Transition immersive
        echo "\n" . self::CLR_PLAYER . "  [!] DÉCODAGE_DES_SECTEURS_NOYAU..." . self::CLR_RESET . "\n";
        
        $loading = [" 00101", " 11010", " 01110", " 10101"];
        foreach ($loading as $bit) {
            echo self::CLR_DIM . $bit . self::CLR_RESET;
            usleep(150000);
        }
        echo "\n  SYSTÈME_PRÊT.\n";
        usleep(300000);
    }
}
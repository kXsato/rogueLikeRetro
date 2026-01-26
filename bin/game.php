<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Game;
use App\States\ExplorationState;

/**
 * Script de lancement du jeu
 */

// 1. Instanciation du moteur (Ceci crée aussi le GameWorld en interne)
$game = new Game();
$world = $game->world;
// 2. Définition de l'état initial
// On utilise changeState pour définir l'Exploration comme premier état actif
$world->changeState(new ExplorationState(),$game);

// 3. Lancement de la boucle de jeu
try {
    $game->run();
} catch (\Exception $e) {
    // Sécurité : en cas de crash, on restaure le terminal proprement
    system("stty cooked echo");
    echo "\n[CRASH] Une erreur critique est survenue : " . $e->getMessage() . "\n";
    exit(1);
}
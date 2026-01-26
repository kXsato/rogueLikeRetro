<?php
namespace App\Core;

class Game {
    private bool $running = true;
    public GameWorld $world;

    public function __construct() {
        // Initialisation du conteneur de simulation
        $this->world = new GameWorld();
    }

    /**
     * Point d'entrée du moteur
     */
    public function run(): void {
        // Mode "Raw" pour capturer les touches instantanément
        system("stty -icanon -echo");

        while ($this->running) {
            $state = $this->world->getCurrentState();
            
            // Si plus d'état actif, on arrête le moteur
            if (!$state) {
                $this->stop();
                break;
            }

            // 1. Rendu graphique
            $state->render($this->world);

            // 2. Capture de l'input (bloquant)
            $input = fread(STDIN, 1);
            
            // Sécurité universelle pour quitter
            if ($input === 'Q') {
                $this->stop();
                break;
            }

            // 3. Délégation de la logique à l'état actif
            $state->handleInput($this, $this->world, $input);
            
            // 4. Mise à jour de la simulation (delta time de 1 tick par défaut)
            $this->world->update($this, 1);
        }

        $this->restoreTerminal();
    }

    public function stop(): void {
        $this->running = false;
    }

    private function restoreTerminal(): void {
        system("stty cooked echo");
        echo "\n[System] Game stopped properly.\n";
    }
}
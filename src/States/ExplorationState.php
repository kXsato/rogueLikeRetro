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
        // Effacement de l'écran pour un rendu fluide
        echo "\033[H\033[2J";
        
        echo "=== " . strtoupper($world->player->name) . " EXPLORE LE MONDE ===\n";
        // echo "Tick: {$world->timeManager->currentTick}\n\n";

        // Rendu de la map ligne par ligne
        for ($y = 0; $y < $world->map->getHeight(); $y++) {
            echo $world->map->renderRow($y, $world->player) . "\n";
        }

        // Interface utilisateur (HUD)
        $p = $world->player;
        echo "\n[HP: {$p->hp}] [LVL: {$p->lvl}] [POS: {$p->pos->x},{$p->pos->y}]";
        echo "\nCommandes: ZQSD pour bouger | Q pour quitter\n";
    }
}

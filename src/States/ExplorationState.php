<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Core\Position;
use App\Entities\Monster;

class ExplorationState implements State {
    
    public function enter(Game $game, GameWorld $world, $payload = null): void {}
    public function exit(Game $game, GameWorld $world): void {}

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));
        
        // 1. Quitter le jeu
        if ($input === 'Q') {
            exit("\nPartie terminée.\n");
        }

        $moved = false;
        $newPos = clone $world->player->pos;

        // 2. Déterminer la nouvelle position
        switch ($input) {
            case 'z': $newPos->y--; $moved = true; break;
            case 's': $newPos->y++; $moved = true; break;
            case 'q': $newPos->x--; $moved = true; break;
            case 'd': $newPos->x++; $moved = true; break;
        }

        // 3. Si le joueur a tenté de bouger
        if ($moved) {
            // Vérifier les collisions avec les monstres
            $targetMonster = null;
            foreach ($world->monsters as $monster) {
                if ($monster->pos->equals($newPos) && $monster->isAlive()) {
                    $targetMonster = $monster;
                    break;
                }
            }

            if ($targetMonster !== null) {
                // Combat : on change d'état (on passe le monstre en payload)
                $game->pushState(new CombatState($targetMonster), $targetMonster);
            } elseif ($world->isWalkable($newPos)) {
                // Déplacement autorisé
                $world->player->pos = $newPos;

                // Le temps avance uniquement si le joueur a bougé
                $world->timeManager->nextTurn($world);
            }
        }

        // 4. Post-déplacement : Vérifier les déclencheurs (Mort ou Item)
        
        // Check Mort
        if ($world->player->hp <= 0) {
            // On envoie le monde en payload pour que l'écran de fin lise les jours/heures
            $game->pushState(new \App\States\GameOverState(), $world);
            return;
        }

        // Check Item au sol
        foreach ($world->items as $item) {
            if ($world->player->pos->equals($item->pos)) {
                // On empile le menu de ramassage
                $game->pushState(new PickItemState(), $item);
                return; 
            }
        }
        //Check si monstre sur la même case
        foreach ($world->monsters as $i => $monster) {
            if ($world->player->pos->equals($monster->pos) && $monster->isAlive()) {
                // On empile l'état de combat
                $game->pushState(new CombatState($monster), $monster);
                return;
            }
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void {
        // La simulation peut tourner ici si nécessaire (ex: régénération passive)
    }

    public function render(GameWorld $world): void {
        $output = "\033[H\033[2J"; // Nettoyage complet
        
        $day = $world->timeManager->currentDay();
        $tick = $world->timeManager->currentTick();
        
        $output .= "=== EXPLORATION - Jour {$day} - Heure: {$tick}h00 ===\n\n";
        $output .= $world->map->getFullFrame($world->player, $world->monsters, $world->items);
        
        $output .= "\n--------------------------------";
        $output .= "\nHP: {$world->player->hp}/{$world->player->maxHp} | POS: {$world->player->pos->x},{$world->player->pos->y}";
        $output .= "\n[ZQSD] Bouger | [Q] Quitter\n";

        echo $output;
    }
}
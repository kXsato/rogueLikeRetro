<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Entities\Monster;

class CombatState implements State
{
    private ?Monster $enemy = null;
    private array $combatLog = [];

    /**
     * L'ennemi est désormais injecté via le payload lors du pushState.
     */
    public function enter(Game $game, GameWorld $world, $payload = null): void
    {
        if ($payload instanceof Monster) {
            $this->enemy = $payload;
            $this->combatLog[] = "Un " . $this->enemy->name . " bloque votre chemin !";
        }
    }

    public function exit(Game $game, GameWorld $world): void {}

    public function handleInput(Game $game, GameWorld $world, string $event): void
    {
        $input = strtolower(trim($event));
        if (!$this->enemy) return;

        $day = $world->timeManager->currentDay();

        if ($input === 'a') {
            // 1. Attaque du joueur
            $result = $world->combatManager->resolveAttack($world->player, $this->enemy, day: $day);
            $this->combatLog = array_merge($this->combatLog, $result->messages);

            if ($result->defenderKilled) {
                $this->removeMonsterFromWorld($world);
                // On utilise popState pour revenir à l'exploration
                $game->popState();
                return;
            }

            // 2. Riposte du monstre
            if ($this->enemy->isAlive()) {
                $counter = $world->combatManager->resolveAttack($this->enemy, $world->player, day: $day);
                $this->combatLog = array_merge($this->combatLog, $counter->messages);

                if (!$world->player->isAlive()) {
                    // On envoie vers l'écran de Game Over
                    $game->pushState(new GameOverState(), $world);
                }
            }
        } elseif ($input === 'f') {
            $this->combatLog[] = "Vous prenez la fuite !";
            $game->popState();
        }
    }

    private function removeMonsterFromWorld(GameWorld $world): void {
        foreach ($world->monsters as $i => $monster) {
            if ($monster === $this->enemy) {
                unset($world->monsters[$i]);
                $world->monsters = array_values($world->monsters);
                break;
            }
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void {}

    public function render(GameWorld $world): void
    {
        $output = "\033[H\033[2J";
        $day = $world->timeManager->currentDay();
        
        $output .= "=== COMBAT - Jour {$day} ===\n\n";
        
        // On affiche quand même la map pour le contexte visuel
        $output .= $world->map->getFullFrame($world->player, $world->monsters, $world->items);

        $output .= "\n--------------------------------";
        if ($this->enemy) {
            $output .= "\nCIBLE : {$this->enemy->name} (HP: {$this->enemy->hp})";
        }
        $output .= "\nVOUS  : HP {$world->player->hp}/{$world->player->maxHp}";
        $output .= "\n--------------------------------\n";

        // Affichage des derniers messages de combat (les 3 derniers)
        $lastLogs = array_slice($this->combatLog, -3);
        foreach ($lastLogs as $log) {
            $output .= "> " . $log . "\n";
        }

        $output .= "\n[A] Attaquer | [F] Fuir\n";
        $output .= "> ";

        echo $output;
    }
}
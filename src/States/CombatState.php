<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Entities\Monster;

class CombatState implements State
{
    private Monster $enemy;

    public function __construct(Monster $enemy)
    {
        $this->enemy = $enemy;
    }

    public function enter(Game $game, GameWorld $world, $payload = null): void
    {
        // Rien de spécial pour l’instant
    }

    public function exit(Game $game, GameWorld $world): void
    {
        // Rien de spécial pour l’instant
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void
    {
        $input = strtolower($event);

        // Jour courant pour le scaling éventuel des monstres
        $day = $world->timeManager->currentDay();

        // Attaque du joueur
        if ($input === 'a') {
            $result = $world->combatManager->resolveAttack($world->player, $this->enemy, day: $day);
            foreach ($result->messages as $msg) {
                echo $msg . PHP_EOL;
            }

            if ($result->defenderKilled) {
                // Retirer le monstre de la liste globale
                foreach ($world->monsters as $i => $monster) {
                    if ($monster === $this->enemy) {
                        unset($world->monsters[$i]);
                        $world->monsters = array_values($world->monsters);
                        break;
                    }
                }

                // Retour à l’exploration
                $world->changeState(new ExplorationState(), $game);
                return;
            }

            // Riposte du monstre si toujours en vie
            if ($this->enemy->isAlive()) {
                $counter = $world->combatManager->resolveAttack($this->enemy, $world->player, day: $day);
                foreach ($counter->messages as $msg) {
                    echo $msg . PHP_EOL;
                }

                if (!$world->player->isAlive()) {
                    echo "\nVous êtes mort...\n";
                    $game->stop();
                    return;
                }
            }
        } elseif ($input === 'f') {
            // Fuite simple : on revient à l’exploration sans bouger le joueur
            $world->changeState(new ExplorationState(), $game);
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void
    {
        // On ne fait pas avancer le temps pendant le combat pour l’instant
    }

    public function render(GameWorld $world): void
    {
        $output = "\033[H\033[2J";
        $day = $world->timeManager->currentDay();
        $output .= "=== COMBAT - Jour {$day} ===\n\n";
        $output .= $world->map->getFullFrame($world->player, $world->monsters);

        $output .= "\n--------------------------------";
        $output .= "\nVous affrontez : {$this->enemy->name} (HP: {$this->enemy->hp})";
        $output .= "\nVos HP: {$world->player->hp}";
        $output .= "\n[A] Attaquer | [F] Fuir | [Q] Quitter\n";

        echo $output;
    }
}

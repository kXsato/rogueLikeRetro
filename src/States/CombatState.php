<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Entities\Monster;
use App\Entities\Boss;

class CombatState implements State
{
    private ?Monster $enemy = null;
    private array $combatLog = [];
    /** Combat terminé : on affiche le résultat et on attend une touche. */
    private bool $combatEnded = false;
    /** true = joueur a gagné, false = joueur a perdu. */
    private bool $playerWon = false;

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
        // Combat terminé : n'importe quelle touche pour continuer
        if ($this->combatEnded) {
            if ($this->playerWon) {
                $game->popState();
            } else {
                $game->pushState(new GameOverState(), $world);
            }
            return;
        }

        $input = $event !== '' ? strtolower(trim($event)) : '';
        if (!$this->enemy) {
            return;
        }

        $day = $world->timeManager->currentDay();

        if ($input === 'a') {
            $result = $world->combatManager->resolveAttack($world->player, $this->enemy, day: $day);
            $this->combatLog = array_merge($this->combatLog, $result->messages);

            if ($result->defenderKilled) {
                $this->removeMonsterFromWorld($world);
                $this->combatEnded = true;
                $this->playerWon = true;
                return;
            }

            if ($this->enemy->isAlive()) {
                $counter = $world->combatManager->resolveAttack($this->enemy, $world->player, day: $day);
                $this->combatLog = array_merge($this->combatLog, $counter->messages);

                if (!$world->player->isAlive()) {
                    $this->combatEnded = true;
                    $this->playerWon = false;
                }
            }
        } elseif ($input === 'f') {
            $this->combatLog[] = "Vous prenez la fuite !";
            if ($this->enemy instanceof Boss) {
                $this->enemy->startSleepPhase();
            }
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

        // Encadré résultat de combat (derniers échanges)
        $output .= "\n--- Dernier tour ---\n";
        $lastLogs = array_slice($this->combatLog, -10);
        foreach ($lastLogs as $log) {
            $output .= "  " . $log . "\n";
        }
        if (empty($this->combatLog)) {
            $output .= "  (Appuyez sur [A] pour attaquer)\n";
        }

        if ($this->combatEnded) {
            $output .= "\n╔════════════ RÉSULTAT DU COMBAT ════════════╗\n";
            $output .= $this->playerWon
                ? "║  Vous avez gagné !\n"
                : "║  Vous avez perdu...\n";
            $output .= "╚════════════════════════════════════════════╝\n";
            $output .= "\n  Appuyez sur une touche pour continuer.\n";
        } else {
            $output .= "\n[A] Attaquer | [F] Fuir | [Shift+Q] Quitter\n";
            $output .= "> ";
        }

        echo $output;
    }
}
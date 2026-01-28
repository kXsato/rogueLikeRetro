<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Entities\Monster;

class CombatState implements State
{
    private Monster $enemy;
    /** @var string[] Historique complet du combat en cours */
    private array $log = [];
    /** Indique si le combat est terminé (vainqueur déjà déterminé) */
    private bool $combatEnded = false;
    /** Indique si le joueur est mort à l'issue du combat */
    private bool $playerDied = false;
    /** Nom du vainqueur (héros ou ennemi) */
    private ?string $winnerName = null;
    /** Rôle du vainqueur (Héros / Ennemi) */
    private ?string $winnerRole = null;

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

        // Si le combat est déjà terminé, n'importe quelle touche ramène à l'exploration
        if ($this->combatEnded) {
            if ($this->playerDied) {
                // On enchaîne vers l'écran de Game Over avec les infos de temps
                $world->pushState(new GameOverState(), $game, $world->timeManager);
            } else {
                // Victoire du joueur : retour à l'exploration
                $world->changeState(new ExplorationState(), $game);
            }
            return;
        }

        // Jour courant pour le scaling éventuel des monstres
        $day = $world->timeManager->currentDay();

        // Attaque du joueur
        if ($input === 'a') {
            $result = $world->combatManager->resolveAttack($world->player, $this->enemy, day: $day);
            // On ajoute les messages de l'attaque du joueur à l'historique
            $this->log = array_merge($this->log, $result->messages);

            if ($result->defenderKilled) {
                // Retirer le monstre de la liste globale
                foreach ($world->monsters as $i => $monster) {
                    if ($monster === $this->enemy) {
                        unset($world->monsters[$i]);
                        $world->monsters = array_values($world->monsters);
                        break;
                    }
                }

                // Le combat est fini : on affiche encore l'écran une fois.
                // Au prochain input, on reviendra à l'exploration.
                $this->combatEnded = true;
                $this->winnerName = $world->player->name;
                $this->winnerRole = 'Héros';
                return;
            }

            // Riposte du monstre si toujours en vie
            if ($this->enemy->isAlive()) {
                $counter = $world->combatManager->resolveAttack($this->enemy, $world->player, day: $day);
                $this->log = array_merge($this->log, $counter->messages);

                if (!$world->player->isAlive()) {
                    // Le joueur est mort : on marque la fin du combat,
                    // l'écran reste affiché et un nouvel input enverra vers GameOverState.
                    $this->combatEnded = true;
                    $this->playerDied = true;
                    $this->winnerName = $this->enemy->name;
                    $this->winnerRole = 'Ennemi';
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
        $output .= "\n[A] Attaquer | [F] Fuir | [Shift]+[Q] Quitter";

        // Résumé stylé du vainqueur quand le combat est terminé
        if ($this->combatEnded && $this->winnerName !== null && $this->winnerRole !== null) {
            $output .= "\n\n╔════════════   RÉSULTAT DU COMBAT   ════════════╗\n";
            $output .= "║ VAINQUEUR : {$this->winnerName} ({$this->winnerRole})\n";
            $output .= "╚═════════════════════════    ═══════════════════╝\n";
        }

        // Affiche l'historique du déroulement du combat (ligne par ligne) dans un encadré
        $output .= "\n\n╔════════════════   JOURNAL DU COMBAT    ═══════════════╗\n";
        if (!empty($this->log)) {
            // On limite aux 20 dernières lignes pour ne pas casser l'affichage
            $lines = array_slice($this->log, -20);
            foreach ($lines as $line) {
                $output .= "║ " . $line . "\n";
            }
        } else {
            $output .= "║ Aucun échange encore. Appuyez sur A pour attaquer.\n";
        }
        $output .= "╚═════════════════════════     ═════════════════════════╝\n";

        $output .= "\n";

        echo $output;
    }
}

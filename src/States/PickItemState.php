<?php

namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;
use App\Items\Item;

class PickItemState implements State {
    private int $step = 1;
    private string $message = "";
    private ?Item $item = null;

    /**
     * L'item est reçu via le payload lors du pushState dans Game.
     */
    public function enter(Game $game, GameWorld $world, $payload = null): void {
        if ($payload instanceof Item) {
            $this->item = $payload;
        }
    }

    public function exit(Game $game, GameWorld $world): void {}

    public function update(Game $game, GameWorld $world, int $dt): void {}

    public function render(GameWorld $world): void {
        // Sécurité : si le payload a échoué, on tente de récupérer l'item sous le joueur
        if ($this->item === null) {
            foreach ($world->items as $mapItem) {
                if ($mapItem->pos->equals($world->player->pos)) {
                    $this->item = $mapItem;
                    break;
                }
            }
        }

        echo "\033[H\033[J"; 
        echo "=== MENU OBJET ===\n\n";
        
        if ($this->item) {
            if ($this->step === 1) {
                echo "  Vous avez trouvé : \033[1m" . $this->item->name . "\033[0m\n";
                echo "  Voulez-vous l'utiliser ? (O/N)\n\n";
                echo "  [Note] : L'objet sera consommé dans tous les cas.\n";
                echo "  [Note] : Vos points de vie sont plafonnés à {$world->player->maxHp}.\n\n";
                echo "  > ";
            } else {
                echo "  " . $this->message . "\n\n";
                echo "  [Appuyez sur Entrée pour continuer]";
            }
        } else {
            echo "  Aucun objet n'a été détecté ici...\n";
            echo "  [Appuyez sur Entrée pour quitter]";
        }
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));

        if ($this->step === 1 && $this->item) {
            if ($input === 'o') {
                // Utilisation de l'objet (useOn doit retourner le message de HealEffect)
                $res = $this->item->useOn($world->player);
                $this->message = "Résultat : " . $res;
                
                // On retire l'item du monde
                $world->removeItem($this->item);
                $this->step = 2;
            } elseif ($input === 'n') {
                // On retire quand même l'objet du sol comme demandé et on quitte
                $world->removeItem($this->item);
                $game->popState();
            }
        } elseif ($this->step === 2 || ($this->item === null && $event === "")) {
            // Retour à l'exploration
            $game->popState();
        }
    }
}
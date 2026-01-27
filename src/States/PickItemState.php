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

    public function enter(Game $game, $manager, $payload = null): void {
        if ($payload instanceof Item) {
            $this->item = $payload;
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void {}

    public function render(GameWorld $world): void {
        // --- LE FIX RADICAL ---
        // Si l'item est null (premier try raté), on scanne le sol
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
                echo "  Attention, cet objet sera supprimé même si vous ne l'utilisez pas.\n";
                echo "  Attention, si vous ne pouvez pas dépasser les 100 points de vie.\n";
                echo "  > ";
            } else {
                echo "  " . $this->message . "\n\n";
                echo "  [Appuyez sur Entrée pour continuer]";
            }
        } else {
            // Sécurité si vraiment il n'y a rien au sol
            echo "  Aucun objet n'a été détecté ici...\n";
            echo "  [Appuyez sur Entrée pour quitter]";
        }
    }

    public function handleInput(Game $game, GameWorld $world, string $event): void {
        $input = strtolower(trim($event));

        // Si l'item a été trouvé par le render, on peut l'utiliser ici
        if ($this->step === 1 && $this->item) {
            if ($input === 'o') {
                $res = $this->item->useOn($world->player);
                $this->message = "Résultat : " . $res;
                $world->removeItem($this->item);
                $this->step = 2;
            } elseif ($input === 'n') {
                $world->popState($game);
                $world->removeItem($this->item);
            }
        } elseif ($this->step === 2 || ($this->item === null && $event === "")) {
             $world->popState($game);
        }
    }

    public function exit(Game $game, GameWorld $world): void {}
}
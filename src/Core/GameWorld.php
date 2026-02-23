<?php
namespace App\Core;

use App\World\Map;
use App\Entities\Player;
use App\Items\Item;
use App\World\LevelManager;
use App\Managers\TimeManager;
use App\Systems\CombatManager;

class GameWorld {
    public Map $map;
    public Player $player;
    public array $monsters = []; // Contient Slimes ET Boss
    public array $items = [];
    public TimeManager $timeManager;
    public CombatManager $combatManager;

    public function __construct() {
        $levelManager = LevelManager::getInstance();
        $this->timeManager = new TimeManager();
        $this->combatManager = new CombatManager();

        $this->map = $levelManager->generateLevel(80, 24);
        $this->player = new Player($levelManager->getplayerspawn($this->map), "Programme Alpha");

        // RÉCUPÉRATION DU JOUR
        $currentDay = $this->timeManager->currentDay();

        // PEUPLEMENT
        $this->monsters = $levelManager->placeMonsters($this->map, $currentDay);
        
        // On récupère le tableau de boss (soit vide [], soit [Boss])
        $bosses = $levelManager->placeBoss($this->map, $currentDay);
        
        // FUSION IMPORTANTE
        $this->monsters = array_merge($this->monsters, $bosses);

        $this->items = $levelManager->placeItems($this->map, 8);
    }

    /**
     * Vérifie si une case est marchable (pas un mur)
     */
    public function isWalkable(Position $pos): bool {
        // Sécurité pour ne pas sortir des index de la map
        if ($pos->x < 0 || $pos->y < 0 || $pos->x >= $this->map->getWidth() || $pos->y >= $this->map->getHeight()) {
            return false;
        }
        return !$this->map->getTile($pos->x, $pos->y)->isObstacle;
    }

    /**
     * Maintient un nombre minimum de monstres, d'items et un boss (jours prévus).
     * Appelé à chaque changement de jour.
     */
    public function replenishMonstersAndItems(): void {
        LevelManager::getInstance()->replenish($this);
    }

    /**
     * Supprime un item ramassé
     */
    public function removeItem(Item $itemToRemove): void {
        foreach ($this->items as $key => $item) {
            if ($item === $itemToRemove) {
                unset($this->items[$key]);
                // On réindexe le tableau pour éviter des trous dans les index
                $this->items = array_values($this->items);
                return;
            }
        }
    }
}